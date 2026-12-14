<?php
/**
 * Estende la classe WC_Payment_Gateway di WooCommerce aggiungendo il nuovo gateway Carte Cultura
 *
 * @author ilGhera
 * @package wc-carte-cultura/includes
 *
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * WCCC_Gateway class
 *
 * @since 1.0.0
 */
class WCCC_Gateway extends WC_Payment_Gateway {

	/**
	 * The constructor
	 *
	 * @return void
	 */
	public function __construct() {

		$this->plugin_id          = 'woocommerce_carte_cultura';
		$this->id                 = 'carte-cultura';
		$this->has_fields         = true;
		$this->method_title       = __( 'Carte Cultura', 'wc-carte-cultura' );
		$this->method_description = __( 'Consente ai diciottenni di utilizzare buoni Carta Cultura Giovani e Carta del Merito per l\'acquisto di materiale didattico.', 'wc-carte-cultura' );

		if ( get_option( 'wccc-image' ) ) {

			$this->icon = WCCC_URI . 'images/carte-cultura.png';

		}

		$this->init_form_fields();
		$this->init_settings();

		$this->title       = $this->get_option( 'title' );
		$this->description = $this->get_option( 'description' );

		/* Actions */
		add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		add_action( 'woocommerce_order_details_after_order_table', array( $this, 'display_code' ), 10, 1 );
		add_action( 'woocommerce_email_after_order_table', array( $this, 'display_code' ), 10, 1 );
		add_action( 'woocommerce_admin_order_data_after_billing_address', array( $this, 'display_code' ), 10, 1 );

	}

	/**
	 * Campi relativi al sistema di pagamento, modificabili nel back-end
	 */
	public function init_form_fields() {

		$this->form_fields = apply_filters(
			'wc_offline_form_fields',
			array(
				'enabled'     => array(
					'title'   => __( 'Enable/Disable', 'wc-carte-cultura' ),
					'type'    => 'checkbox',
					'label'   => __( 'Abilita pagamento con Carte Cultura', 'wc-carte-cultura' ),
					'default' => 'yes',
				),
				'title'       => array(
					'title'       => __( 'Title', 'wc-carte-cultura' ),
					'type'        => 'text',
					'description' => __( 'This controls the title which the user sees during checkout.', 'wc-carte-cultura' ),
					'default'     => __( 'Carte Cultura', 'wc-carte-cultura' ),
					'desc_tip'    => true,
				),
				'description' => array(
					'title'   => __( 'Messaggio utente', 'wc-carte-cultura' ),
					'type'    => 'textarea',
					'default' => __( 'Consente ai diciottenni di utilizzare buoni Carta Cultura Giovani e Carta del Merito per l\'acquisto di materiale didattico.', 'wc-carte-cultura' ),
				),
			)
		);

	}

	/**
	 * Campo per l'inserimento del buono nella pagina di checkout
	 */
	public function payment_fields() {
		?>
		<p>
			<?php echo wp_kses_post( $this->description ); ?>
			<label for="wc-codice-carte-cultura">
				<?php esc_html_e( 'Inserisci qui il tuo codice', 'wc-carte-cultura' ); ?>
				<span class="required">*</span>
			</label>
			<input type="text" class="wc-codice-carte-cultura" id="wc-codice-carte-cultura" name="wc-codice-carte-cultura" />
		</p>
		<?php
	}

	/**
	 * Restituisce la cateogia prodotto corrispondente al bene acquistabile con il buono
	 *
	 * @param string $purchasable bene acquistabile.
	 * @param array  $categories  gli abbinamenti di categoria salvati nel db.
	 *
	 * @return int l'id di categoria acquistabile
	 */
	public static function get_purchasable_cats( $purchasable, $categories = null ) {

		$wccc_categories = is_array( $categories ) ? $categories : get_option( 'wccc-categories' );

		if ( $wccc_categories ) {

			$bene             = sanitize_title( $purchasable );
			$output           = array();
			$count_categories = count( $wccc_categories );

			for ( $i = 0; $i < $count_categories; $i++ ) {

				if ( array_key_exists( $bene, $wccc_categories[ $i ] ) ) {

					$output[] = $wccc_categories[ $i ][ $bene ];

				}
			}

			return $output;

		}

	}

	/**
	 * Categorie abbinate al buono: prima per ambito, solo se non c'è alcun abbinamento per bene
	 * (es. ambito MUSICA, bene Strumenti musicali).
	 *
	 * @param string $ambito     l'ambito restituito dal Ministero.
	 * @param string $bene       il bene restituito dal Ministero (opzionale).
	 * @param array  $categories gli abbinamenti di categoria salvati nel db.
	 *
	 * @return array|null
	 */
	public static function get_voucher_cats( $ambito, $bene = '', $categories = null ) {

		$cats = self::get_purchasable_cats( $ambito, $categories );

		if ( empty( $cats ) && is_scalar( $bene ) && '' !== trim( (string) $bene ) ) {

			$cats_bene = self::get_purchasable_cats( (string) $bene, $categories );

			if ( ! empty( $cats_bene ) ) {

				return $cats_bene;

			}
		}

		return $cats;

	}

	/**
	 * Tutti i prodotti dell'ordine devono essere della tipologia (cat) consentita dal buono Carte Cultura.
	 *
	 * @param  object $order  the WC order.
	 * @param  string $ambito l'ambito acquistabile con il buono.
	 * @param  string $bene   il bene restituito dal Ministero, usato se l'ambito non ha abbinamenti.
	 *
	 * @return bool
	 */
	public static function is_purchasable( $order, $ambito, $bene = '' ) {

		$wccc_categories = get_option( 'wccc-categories' );
		$cats            = self::get_voucher_cats( $ambito, $bene, $wccc_categories );
		$items           = $order->get_items();
		$output          = true;

		if ( is_array( $cats ) && ! empty( $wccc_categories ) ) {

			foreach ( $items as $item ) {
				$terms = get_the_terms( $item['product_id'], 'product_cat' );
				$ids   = array();

				if ( is_array( $terms ) ) {

					foreach ( $terms as $term ) {

						$ids[] = $term->term_id;

					}
				}

				$results = array_intersect( $ids, $cats );

				if ( ! is_array( $results ) || empty( $results ) ) {

					$output = false;
					continue;

				}
			}
		}

		return $output;

	}

	/**
	 * Add the shortcode to get the specific checkout URL.
	 *
	 * @param array $args the shortcode vars.
	 *
	 * @return mixed the URL
	 */
	public function get_checkout_payment_url( $args ) {

		$order_id = isset( $args['order-id'] ) ? $args['order-id'] : null;

		if ( $order_id ) {

			$order = wc_get_order( $order_id );

			return $order->get_checkout_payment_url();

		}

	}

	/**
	 * Mostra il buono Carte Cultura nella thankyou page, nelle mail e nella pagina dell'ordine.
	 *
	 * @param  object $order the WC order.
	 *
	 * @return void
	 */
	public function display_code( $order ) {

		$data      = $order->get_data();
		$wccc_code = null;

		if ( 'carte-cultura' === $data['payment_method'] ) {

			echo '<p><strong>' . esc_html__( 'Buono Carte Cultura', 'wc-carte-cultura' ) . ': </strong>' . esc_html( $order->get_meta( 'wc-codice-carte-cultura' ) ) . '</p>';

		}
	}

	/**
	 * Processa il buono Carte Cultura inserito
	 *
	 * @param int    $order_id     l'id dell'ordine.
	 * @param string $wccc_code il buono Carte Cultura.
	 * @param float  $import       il totale dell'ordine.
	 *
	 * @return mixed string in caso di errore, 1 in alternativa
	 */
	public static function process_code( $order_id, $wccc_code, $import ) {

		global $woocommerce;

		$output      = 1;
		$order       = wc_get_order( $order_id );
		$soap_client = new WCCC_Soap_Client( $wccc_code, $import );

		try {

			/*Prima verifica del buono*/
			$response      = $soap_client->check();
			$ambito        = $response->checkResp->ambito; // L'ambito acquistabile con il buono inserito.
			$bene          = isset( $response->checkResp->bene ) ? $response->checkResp->bene : '';
			$importo_buono = floatval( $response->checkResp->importo ); // L'importo del buono inserito.

			/*Verifica se i prodotti dell'ordine sono compatibili con i beni acquistabili con il buono*/
			$purchasable = self::is_purchasable( $order, $ambito, $bene );

			if ( ! $purchasable ) {

				$output = __( 'Uno o più prodotti nel carrello non sono acquistabili con il buono inserito.', 'wc-carte-cultura' );

			} else {

				try {

					/* Validazione buono */
					$operation = $soap_client->confirm();

					if ( is_object( $operation ) && 'OK' === $operation->checkResp->esito ) {

						/*Aggiungo il buono Carte Cultura all'ordine*/
						$order->update_meta_data( 'wc-codice-carte-cultura', $wccc_code );

						/* Ordine completato */
						$order->payment_complete();

						/*Svuota carrello*/
						$woocommerce->cart->empty_cart();

					} else {

						$output = $operation->checkResp->esito;
					}
				} catch ( Exception $e ) {

					$output = isset( $e->detail->FaultVoucher->exceptionMessage )
						? $e->detail->FaultVoucher->exceptionMessage
						: $e->getMessage();

				}
			}
		} catch ( Exception $e ) {

			$output = isset( $e->detail->FaultVoucher->exceptionMessage )
				? $e->detail->FaultVoucher->exceptionMessage
				: $e->getMessage();

		}

		return $output;

	}

	/**
	 * Gestisce il processo di pagamento, verificando la validità del buono inserito dall'utente
	 *
	 * @param  int $order_id l'id dell'ordine.
	 *
	 * @return array
	 */
	public function process_payment( $order_id ) {

		$order  = wc_get_order( $order_id );
		$import = floatval( $order->get_total() );
		$notice = null;
		$output = array(
			'result'   => 'failure',
			'redirect' => '',
		);

		$data      = $this->get_post_data();
		$wccc_code = isset( $data['wc-codice-carte-cultura'] ) ? $data['wc-codice-carte-cultura'] : null; // Il buono inserito dall'utente.

		if ( $wccc_code ) {

			$notice = self::process_code( $order_id, $wccc_code, $import );

			if ( 1 === intval( $notice ) ) {

				$output = array(
					'result'   => 'success',
					'redirect' => $this->get_return_url( $order ),
				);

			} else {

				/* Translators: Notifica all'utente nella pagina di checkout */
				wc_add_notice( sprintf( __( 'Buono Carte Cultura - %s', 'wc-carte-cultura' ), $notice ), 'error' );

			}
		}

		return $output;

	}

}


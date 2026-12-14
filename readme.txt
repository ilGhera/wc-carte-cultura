=== WC Carte Cultura ===
Contributors: ghera74
Tags: WooCommerce, payment gateway, Carte Cultura, Carta Docente, 18app
Stable tag: 1.2.2
Requires at least: 4.0
Tested up to: 7.2
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Abilita in WooCommerce il pagamento con Carte Cultura.

== Description ==

Il plugin consente di abilitare sul proprio store il pagamento con Carta della Cultura Giovane e Carta del Merito.
In fase di checkout, il buono inserito dall'utente verrà verificato per validità, credito disponibile e pertinenza in termini di tipologia di prodotto.


= Nore importanti =
Il plugin prevede l'invio di contenuti ad un servizio esterno, in particolare i dati relativi ai prodotti acquistati dall'utente come categoria d'appartenenza e prezzo.

= Indirizzo di destinazione =
[https://ws-cartegiovani.cultura.gov.it/WSUtilizzoVoucherGMWEB/VerificaVoucher](https://ws-cartegiovani.cultura.gov.it/WSUtilizzoVoucherGMWEB/VerificaVoucher)

= Maggiori informazioni sul servizio Carte Cultura: =
[https://cartegiovani.cultura.gov.it/](https://cartegiovani.cultura.gov.it/)

= Informativa privacy del servizio: =
[https://cartegiovani.cultura.gov.it/assets/docs/Infoprivacy_GM_Esercenti.pdf](https://cartegiovani.cultura.gov.it/assets/docs/Infoprivacy_GM_Esercenti.pdf)


= Important notes =
This plugin sends data to an external service, like the categories and the prices of the products bought by the user.

= Service endpoint: =
[https://ws-cartegiovani.cultura.gov.it/WSUtilizzoVoucherGMWEB/VerificaVoucher](https://ws-cartegiovani.cultura.gov.it/WSUtilizzoVoucherGMWEB/VerificaVoucher)

= Service informations: =
[https://cartegiovani.cultura.gov.it/](https://cartegiovani.cultura.gov.it/)

= Service privacy policy: =
[https://cartegiovani.cultura.gov.it/assets/docs/Infoprivacy_GM_Esercenti.pdf](https://cartegiovani.cultura.gov.it/assets/docs/Infoprivacy_GM_Esercenti.pdf)


= Funzionalità =

* Caricamento certificato (.pem)
* Impostazione categorie prodotti WooCommerce acquistabili
* Generazione richiesta certificato (.der) (Premium)
* Generazione certificato (.pem) (Premium)


== Installation ==

= Dalla Bacheca di Wordpress =

* Vai in  Plugin > Aggiungi nuovo.
* Cerca WooCommerce Carte Cultura e scaricalo.
* Attiva Woocommerce Carte Cultura dalla pagina dei Plugin.
* Una volta attivato, vai in <strong>WooCommerce/ WC Carte Cultura</strong> e imposta le tue preferenze.

= Da WordPress.org =

* Scarica WooCommerce Carte Cultura
* Carica la cartella wc-carte-cultura su /wp-content/plugins/ utilizzando il tuo metodo preferito (ftp, sftp, scp, ecc...)
* Attiva WooCommerce Carte Cultura dalla pagina dei Plugin.
* Una volta attivato, vai in <strong>WooCommerce/ WC Carte Cultura</strong> e imposta le tue preferenze.


== Screenshots ==
1. Carica il tuo certificato
2. Genera il file .der per richiedere il tuo certificato (Premium)
3. Crea il tuo certificato (Premium)
4. Imposta le categorie dei prodotti acquistabili
5. Metodo di pagamento in pagina di checkout

== Changelog ==

= 1.2.2 =
Data di rilascio: 14 Dicembre, 2026

* Compatibilità: WooCommerce 11.3.2
* Correzione bug: i buoni Strumenti musicali vengono accettati, il controllo delle categorie considera anche il bene indicato dal buono

= 1.2.1 =
Data di rilascio: 10 Dicembre, 2026

* Compatibilità: WordPress 7.2

= 1.2.0 =
Data di rilascio: 3 Dicembre, 2026

* Miglioramento: ambito Strumenti musicali per Carta Cultura Giovani e Carta del Merito

= 1.1.10 =
Data di rilascio: 26 Novembre, 2026

* Compatibilità: WooCommerce 11.3.1

= 1.1.9 =
Data di rilascio: 19 Novembre, 2026

* Correzione bug: barra laterale delle impostazioni ripristinata
* Correzione bug: link al premium nella lingua dell'utente, con tracciamento

= 1.1.8 =
Data di rilascio: 12 Novembre, 2026

* Compatibilità: WooCommerce 11.3.0

= 1.1.7 =
Data di rilascio: 5 Novembre, 2026

* Compatibilità: WooCommerce 11.2.2

= 1.1.6 =
Data di rilascio: 15 Ottobre, 2026

* Compatibilità: WooCommerce 11.2.1
* Correzione bug: niente fatal se manca l'estensione PHP SOAP

= 1.1.5 =
Data di rilascio: 8 Ottobre, 2026

* Compatibilità: WooCommerce 11.2.0

= 1.1.4 =
Data di rilascio: 24 Settembre, 2026

* Compatibilità: WooCommerce 11.1.2

= 1.1.3 =
Data di rilascio: 10 Settembre, 2026

* Compatibilità: WooCommerce 11.1.0

= 1.1.2 =
Data di rilascio: 20 Agosto, 2026

* Compatibilità: WordPress 7.1

= 1.1.1 =
Data di rilascio: 14 Agosto, 2026

* Correzione bug: aggiunge organisation.uri a CC
* Correzione bug: aggiungi organisation field al publiccode.yml (CC)

= 1.1.0 =
Data di rilascio: 4 Febbraio, 2026

* Implementazione: Mostra data di scadenza del certificato .pem
* Implementazione: Gestione password solo per certificati con chiave privata cifrata
* Miglioramento: Utilizzo WP_Filesystem API per upload certificato
* Update: Supporto WP 6.8

= 1.0.0 =
Data di rilascio: 12 Giugno, 2025

* Update: Supporto WP 6.8
* Update: Supporto WC 9.5
* Implementazione: WordPress Coding standards

= 0.9.0 =
Data di rilascio: 1 Febbraio, 2024

* Prima release.

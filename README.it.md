# Anchorline - Menu Anchor Links

[English](README.md)

Un plugin WordPress per i menu che puntano a sezioni di una pagina.

Disponibile nella directory ufficiale dei plugin di WordPress.org: [Anchorline - Menu Anchor Links](https://wordpress.org/plugins/anchorline/).

Aggiungi al menu una voce che punta a `https://example.com/#servizi` e WordPress la segna come pagina corrente appena sei in home: ignora quello che viene dopo il `#`, quindi tutte le voci-ancora di quella pagina risultano "correnti" insieme. Anchorline risolve il problema.

## Cosa fa

**Sempre attivo, senza impostazioni:**

- Le voci di menu che puntano a un'ancora non ricevono mai `current-menu-item` né `aria-current="page"`.
- I loro genitori perdono le classi `current-menu-parent` e `current-menu-ancestor` ricevute solo per colpa della voce-ancora, quindi non si accendono nemmeno le voci delle tendine. I genitori che sono correnti per altri motivi le mantengono.
- Un `#` da solo (segnaposto comune per le voci padre delle tendine) non viene considerato un'ancora.

**Evidenziazione durante lo scroll, opzionale** (Impostazioni > Lettura, spenta di default):

- Mentre una sezione è sullo schermo, la sua voce di menu riceve `anchorline-active` e `aria-current="location"`.
- Con "Theme highlight" attivo riceve anche `current-menu-item`, così il tema la colora come la pagina corrente senza CSS in più; intanto la voce della pagina stessa si fa da parte, così ne resta evidenziata una sola.
- "Top offset" tiene conto di un header fisso o sticky.
- Circa 2 KB di JavaScript senza dipendenze, caricato solo quando l'opzione è attiva.

La correzione lato server funziona con i menu classici (`wp_nav_menu()`), quelli usati dalla maggior parte dei temi. L'evidenziazione durante lo scroll funziona con i menu classici e con il blocco Navigazione.

## Per sviluppatori

Il filtro `anchorline_is_anchor_item` decide se una voce di menu va trattata come ancora:

```php
// Considera ancore solo i link alla home.
add_filter( 'anchorline_is_anchor_item', function ( $is_anchor, $item ) {
	return $is_anchor && 0 === strpos( $item->url, home_url( '/#' ) );
}, 10, 2 );
```

## Installazione

Dalla bacheca di WordPress: **Plugin > Aggiungi nuovo**, cerca "Anchorline", installalo e attivalo. Gli aggiornamenti arrivano dalla normale schermata degli aggiornamenti di WordPress. La correzione funziona appena il plugin è attivo; l'evidenziazione durante lo scroll è in Impostazioni > Lettura.

Senza WordPress.org: dalla pagina [releases](https://github.com/gioxx/wp-anchorline/releases) scarica `anchorline-<versione>.zip` e caricalo da **Plugin > Aggiungi nuovo > Carica plugin**. Gli aggiornamenti da GitHub funzionano con [Git Updater](https://git-updater.com/).

## Licenza

[GPLv2 o successiva](LICENSE).

Altri plugin: [wordpress.gxware.org](https://wordpress.gxware.org/)

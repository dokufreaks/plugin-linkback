<?php

/**
 * Hungarian language file
 *
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author     Gina Haeussge <osd@foosel.net>
 *
 * Translation credits:
 * @author Szíjártó Levente Pál <szijartoleventepal@gmail.com>
 */
 
$lang['enable_pingback'] = 'Pingback-visszahivatkozások engedélyezése.';
$lang['enable_trackback'] = 'Trackback-visszahivatkozások engedélyezése.';
$lang['order'] = 'Visszahivatkozások küldési kísérleteinek sorrendje.';
$lang['range'] = 'Az automatikus felfedezés érdekében lekért adatok mennyisége a hivatkozott oldalról (kilobájtban megadva).';
$lang['allow_guests'] = 'Visszahivatkozások küldésének engedélyezése nem regisztrált felhasználók számára.';
$lang['enabled_namespaces'] = 'Azon névterek, amelyekben alapértelmezésből engedélyezve van a visszahivatkozások küldése (vesszővel elválasztva; * karakter esetén mindenhol).';
$lang['ping_internal'] = 'Belső hivatkozások pingelése (pl.: korábbi blogbejegyzések kereszthivatkozásához).';
$lang['show_trackback_url'] = 'Trackback-cím megjelenítése az engedélyezett webhelyeken.';
$lang['log_processing'] = 'A bejövő visszahivatkozások feldolgozásának naplózása (a linkback.log fájlnevű napló a cache-dir könyvtárban lesz tárolva).';

$lang['usefavicon'] = 'Bejövő visszahivatkozások weblapikonjának megjelenítése.';
$lang['favicon_default'] = 'Helyettesítő weblapikon webcíme, ha a küldő nem rendelkezik eggyel.';

$lang['antispam_linkcount_enable'] = 'Hivatkozásszámlálós védekezés bekapcsolása.';
$lang['antispam_linkcount_moderate'] = 'Kezelés a megengedett hivatkozásszám túllépése esetén, törlés helyett.';
$lang['antispam_linkcount_max'] = 'A kivonatban megengedett maximális hivatkozások száma.';

$lang['antispam_wordblock_enable'] = 'Szókorlátozós védekezés bekapcsolása.';
$lang['antispam_wordblock_moderate'] = 'Kezelés tiltólistás szó észlelése esetén, törlés helyett.';

$lang['antispam_host_enable'] = 'Gépneves védekezés bekapcsolása.';
$lang['antispam_host_moderate'] = 'Kezelés, ha a küldő webhely címe és gépneve nem egyezik, törlés helyett.';

$lang['antispam_link_enable'] = 'Hivatkozós védekezés bekapcsolása.';
$lang['antispam_link_moderate'] = 'Kezelés, ha a küldő webhely mégsem hivatkozik a wikire, törlés helyett.';

$lang['akismet_enable'] = 'Akismetes védekezés bekapcsolása.';
$lang['akismet_apikey'] = '<a href="http://wordpress.com/signup/">Akismet API-kulcs</a>. A bővítmény enélkül nem működik!';
$lang['akismet_moderate'] = 'Kezelés, ha az Akismet kéretlen tartalomnak érzékeli a küldő webhelyet, törlés helyett.';

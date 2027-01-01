<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Turkish translation by ESQARE (http://www.phpbbturkey.com)
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, array(
	// Manage page
	'ACP_PAGES_MANAGE'					=> 'Sayfaları yönet',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Bu sayfadan özel sabit sayfalar ekleyebilir, düzenleyebilir ve silebilirsiniz.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Sayfa oluştur',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Alttaki formu kullanarak mesaj panonuz için yeni bir özel sabit sayfa oluşturabilirsiniz.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Sayfayı düzenle',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Alttaki formu kullanarak mesaj panonuzda mevcut olan özel sabit sayfayı güncelleyebilirsiniz.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Başlık',
	'ACP_PAGES_DESCRIPTION'				=> 'Açıklama',
	'ACP_PAGES_ROUTE'					=> 'Yol',
	'ACP_PAGES_TEMPLATE'				=> 'Şablon',
	'ACP_PAGES_ORDER'					=> 'Sıra',
	'ACP_PAGES_LINK'					=> 'Bağlantı',
	'ACP_PAGES_VIEW'					=> 'Sayfayı görüntüle',
	'ACP_PAGES_VIEW_SAVED'	=> 'Kaydedilen sayfayı görüntüle (yeni bir sekmede açılır)',
	'ACP_PAGES_STATUS'					=> 'Durum',
	'ACP_PAGES_ALL_STATUSES'			=> 'Tüm durumlar',
	'ACP_PAGES_FILTER'					=> 'Filtrele',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Bu filtrelerle eşleşen sayfa yok',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Arama metni çok uzun. Metni kısaltıp tekrar deneyin.',
	'ACP_PAGES_PUBLISHED'				=> 'Yayınlandı',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Yayınlandı (sadece üyeler)',
	'ACP_PAGES_PRIVATE'					=> 'Özel',
	'ACP_PAGES_EMPTY'					=> 'Hiç bir sayfa bulunamadı',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Sayfa bağlantılarını yeniden sıralama',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Bir bağlantı konumu seçin ve sayfalarını istediğiniz sıraya taşıyın. Kaydettiğinizde değişiklikler bu konuma uygulanır.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Sıralarını ayarlamak için en az iki sayfayı aynı bağlantı konumuna atayın.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Kaydedilmemiş değişiklikleriniz var.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Bağlantı sırasını kaydet',
	'ACP_PAGES_ORDER_SAVED'	=> 'Sayfa bağlantılarının sırası kaydedildi.',
	'ACP_PAGES_ORDER_STALE'	=> 'Sayfa bağlantıları veya sıraları değişti. Mevcut listeyi inceleyin ve tekrar deneyin.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Sayfa bağlantısı simge önbelleği',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Sayfa bağlantıları için özel görsel dosyaları ekledikten, yeniden adlandırdıktan, taşıdıktan veya kaldırdıktan sonra simge önbelleğini temizleyin.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Simge önbelleğini temizle',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Bu sayfayı silmek istediğinize emin misiniz?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Sayfa başarıyla silindi.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Sayfa silinemedi.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Sayfa başarıyla eklendi.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Sayfa başarıyla güncellendi.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Sayfa düzenlenemedi.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Gerekli alan eksik',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Giriş, özgün ve benzersiz değil.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Giriş, illegal karakterler içeriyor.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Sayfa ayarları',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Sayfaya erişim',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Sayfa görünümü',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Sayfa bağlantıları',
	'ACP_PAGES_FORM_TITLE'				=> 'Sayfa başlığı',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (zorunlu)',
	'ACP_PAGES_FORM_DESC'				=> 'Sayfa açıklaması',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'YKP’deki sayfa listesinde gösterilir.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'İmleç bağlantının üzerine geldiğinde açıklamayı göster',
	'ACP_PAGES_FORM_ROUTE'				=> 'Sayfa URL yolu',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Sayfanın URL adresinin son bölümü, örneğin <samp>%1$s<strong>%2$s</strong></samp>. Yalnızca harf, rakam, kısa çizgi ve alt çizgi kullanın.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'yolunuz',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sayfa içeriği',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'İçerik önizlemesi',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Bu önizleme, taslak içeriğinizin nasıl biçimlendirildiğini gösterir. Güvenlik nedeniyle harici görseller ve medya yerine yer tutucular gösterilir ve etkileşimli özellikler devre dışı bırakılır. Yayımlanan sayfanın görünümü, şablona ve ziyaretçinin stiline göre değişebilir.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Gömülü medya',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Önizleme hazırlanıyor…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Önizleme görüntülenemedi.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Taslak önizleme için çok büyük. Önizleme boyutu sınırı %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Önizlemeyi yeniden dene',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'İçerik Markdown, normal phpBB BBCode’ları, ifadeler ve sihirli URL’ler kullanılarak oluşturulabilir veya HTML modu etkinleştirilebilir. HTML modunda Markdown, BBCode’lar, ifadeler ve sihirli URL’ler çalışmaz; ancak geçerli herhangi bir HTML sözdizimini kullanabilirsiniz. Bu içerik mevcut bir HTML şablonuna ekleneceğinden DOCTYPE, HTML, BODY veya HEAD etiketlerini eklememelisiniz. Bununla birlikte IFRAME, SCRIPT, STYLE, EMBED, VIDEO vb. diğer tüm HTML biçimlendirme etiketleri kullanılabilir.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Markdown’ı ayrıştır',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'İfadeler',
	'ACP_PAGES_STATUS_LINKS'	=> 'Otomatik bağlantılar',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Sayfa şablonu',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Özel bir sayfa şablonu kullan',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> '<samp>pages_*.html</samp> adlı özel şablon temaları phpBB’nin <samp>styles/*/template</samp> dizinine eklenebilir.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Seçilen şablonu destekleyen kurulu stiller yukarıda gösterilir. Ziyaretçinin stili seçili şablonu desteklemiyorsa, stilin desteklediği varsayılan şablon kullanılır.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Dosya eksik',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Tüm kurulu stiller',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Herhangi bir kurulu stilde mevcut değildir',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Kurulu stillerin hiçbiri kaydedilen şablonu desteklemiyor. Ziyaretçiler, stilleri destekliyorsa varsayılan şablonu görür. Başka bir şablon seçene kadar kaydedilen seçim korunur.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Yüklü bir stil tarafından desteklenen bir sayfa şablonu seçin.',
	'ACP_PAGES_FORM_LINKS'				=> 'Sayfa bağlantı yerleri',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Bu sayfaya olan bağlantıların nerede görüneceğini seçin. Bu sayfaya olan tüm bağlantıları kaldırmak için tüm onay kutularını temizleyin.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Sayfa link simgesi',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Bir <a href="%s" target="_blank">Font Awesome</a> simgesinin adını girin. Eşleşen özel bir görseli veya Sayfalar eklentisinin varsayılan simgesini kullanmak için alanı boş bırakın.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Yüklenen Font Awesome stil sayfasında eşleşen simge yok.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Özel görsel kullan',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Görsel dosyasının adını <samp>pages_</samp> ile başlatın ve ardından <strong>Sayfa URL yolu</strong> alanındaki değeri ekleyin. Dosya uzantısı olarak <samp>.svg</samp>, <samp>.png</samp> veya <samp>.gif</samp> kullanın. Örneğin, yol <samp>%1$s</samp> ise SVG dosyasını <samp>pages_%1$s.svg</samp> olarak adlandırın.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Görseli tüm stillerde kullanmak için phpBB kurulumunuzdaki <samp>images/pages/all/</samp> klasörüne yükleyin. Belirli bir stilde farklı bir görsel kullanmak için görseli <samp>images/pages/&lt;style&gt;/</samp> klasörüne yükleyin ve <samp>&lt;style&gt;</samp> yerine o stilin klasör adını yazın.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Bir görsel dosyası ekledikten, dosyayı yeniden adlandırdıktan, taşıdıktan veya kaldırdıktan sonra değişiklikleri görmek için <strong>%2$s</strong> bölümüne gidin ve <strong>%1$s</strong> düğmesini seçin.',
	'ACP_PAGES_VISIBILITY'	=> 'Sayfa görünürlüğü',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Yayınlanan sayfalar seçilen hedef kitlenin kullanımına sunulur. Özel sayfaları yalnızca yöneticiler görüntüleyebilir.',
	'ACP_PAGES_AUDIENCE'	=> 'Sayfaya erişim',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Yayınlandığında sayfaya kimlerin erişebileceğini seçin.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Herkes',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Yalnızca kayıtlı kullanıcılar',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Tarayıcı başlığı',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Tarayıcı sekmelerinde gösterilen başlık biçimini seçin.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Sayfa başlığı - Site adı',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Site adı - Sayfa başlığı',
	'PARSE_HTML'						=> 'HTML ayrıştır',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Gezinme çubuğu – SSS bağlantısından önce',
	'NAV_BAR_LINKS_AFTER'				=> 'Gezinme çubuğu – SSS bağlantısından sonra',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Gezinme çubuğu – gezinme yolundan önce',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Gezinme çubuğu – gezinme yolundan sonra',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Sayfa altı – saat diliminden önce',
	'FOOTER_TIMEZONE_AFTER'				=> 'Sayfa altı – saat diliminden sonra',
	'FOOTER_TEAMS_BEFORE'				=> 'Sayfa altı – takım bağlantısından önce',
	'FOOTER_TEAMS_AFTER'				=> 'Sayfa altı – takım bağlantısından sonra',
	'QUICK_LINK_MENU_BEFORE'			=> 'Hızlı bağlantılar – menünün en üstünde',
	'QUICK_LINK_MENU_AFTER'				=> 'Hızlı bağlantılar – menünün en altında',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Gezinme çubuğu',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Sayfa altı',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Hızlı bağlantılar',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Diğer konumlar',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'SSS bağlantısından önce',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'SSS bağlantısından sonra',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Gezinme yolundan önce',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Gezinme yolundan sonra',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Saat diliminden önce',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Saat diliminden sonra',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Takım bağlantısından önce',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Takım bağlantısından sonra',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Menünün en üstünde',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Menünün en altında',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Telif hakkı bildiriminden önce',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Telif hakkı bildiriminden sonra',
));

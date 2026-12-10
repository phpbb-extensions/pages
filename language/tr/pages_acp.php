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
	'ACP_PAGES_STATUS'					=> 'Durum',
	'ACP_PAGES_PUBLISHED'				=> 'Yayınlandı',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Yayınlandı (sadece üyeler)',
	'ACP_PAGES_PRIVATE'					=> 'Özel',
	'ACP_PAGES_EMPTY'					=> 'Hiç bir sayfa bulunamadı',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Sayfa bağlantısı simge önbelleği',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Sayfa bağlantıları için özel görsel dosyaları ekledikten, yeniden adlandırdıktan, taşıdıktan veya kaldırdıktan sonra simge önbelleğini temizleyin.',
	'ACP_PAGES_ICON_CACHE_PURGE'			=> 'Simge önbelleğini temizle',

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
	'ACP_PAGES_OPTIONS'					=> 'Sayfa seçenekleri',
	'ACP_PAGES_FORM_TITLE'				=> 'Sayfa başlığı',
	'ACP_PAGES_FORM_TITLE_EXPLAIN'		=> 'Bu gerekli bir alandır.',
	'ACP_PAGES_FORM_DESC'				=> 'Sayfa açıklaması',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Bu, sadece YKP’de sayfaların listesinde gösterilecektir.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Bağlantı başlığı olarak göster',
	'ACP_PAGES_FORM_ROUTE'				=> 'Sayfa URL yolu',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> '<strong>yol</strong>, sayfaya bağlantı vermek için belirlenen, sayfanın URL adresinin sonunda kullanılacak benzersiz bir tanımlayıcıdır, ör. <samp>http://www.phpbb.com/<strong>yol</strong></samp>. Sadece harfler, rakamlar, tire ve alt çizgilere izin verilir. Bu zorunlu bir alandır.',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sayfa içeriği',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'İçerik Markdown, normal phpBB BBCode’ları, ifadeler ve sihirli URL’ler kullanılarak oluşturulabilir veya HTML modu etkinleştirilebilir. HTML modunda Markdown, BBCode’lar, ifadeler ve sihirli URL’ler çalışmaz; ancak geçerli herhangi bir HTML sözdizimini kullanabilirsiniz. Bu içerik mevcut bir HTML şablonuna ekleneceğinden DOCTYPE, HTML, BODY veya HEAD etiketlerini eklememelisiniz. Bununla birlikte IFRAME, SCRIPT, STYLE, EMBED, VIDEO vb. diğer tüm HTML biçimlendirme etiketleri kullanılabilir.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Markdown’ı ayrıştır',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Sayfa şablonu',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> '<samp>pages_*.html</samp> adlı özel şablon temaları phpBB’nin <samp>styles/*/template</samp> dizinine eklenebilir.',
	'ACP_PAGES_FORM_TEMPLATE_SELECT'	=> 'Bir şablon seçin',
	'ACP_PAGES_FORM_ORDER'				=> 'Sayfa sırası',
	'ACP_PAGES_FORM_ORDER_EXPLAIN'		=> 'Sayfalar bu alana göre sıralanacaktır, bağlantıların görünme sırasını organize edebilirsiniz. Düşük sayılar yüksek sayılardan önceliklidir.',
	'ACP_PAGES_FORM_LINKS'				=> 'Sayfa bağlantı yerleri',
	'ACP_PAGES_FORM_LINKS_EXPLAIN'		=> 'Bu sayfaya görünebilir bağlantı verilecek bir ya da daha fazla yer seçin. Birden fazla öge seçmek için CTRL+TIKLA (ya da Mac’te CMD+TIKLA) fare/klavye kombinasyonunu kullanın.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Sayfa link simgesi',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Bu sayfanın bağlantılarında kullanmak için bir <a href="%s" target="_blank">Font Awesome</a> simgesinin adını girin. Eşleşen bir özel görsel varsa onu, yoksa Sayfalar eklentisinin yerleşik simgesini kullanmak için alanı boş bırakın.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Özel görsel kullan',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Font Awesome alanını boş bırakın. Dosya adını <samp>pages_</samp> ile başlatın, ardından sayfanın URL yolunu ve desteklenen bir uzantıyı (<samp>.svg</samp>, <samp>.png</samp> veya <samp>.gif</samp>) ekleyin. Örneğin, <samp>about</samp> yolu için <samp>pages_about.svg</samp> dosya adını kullanın.',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Dosyayı tüm stillerde kullanmak için phpBB kurulumunuzdaki <samp>images/pages/all/</samp> dizinine yerleştirin. Belirli bir stilde farklı bir görsel kullanmak için <samp>images/pages/&lt;style&gt;/</samp> dizinini kullanın ve <samp>&lt;style&gt;</samp> yerine stilin dizin adını yazın.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Bir simge dosyasını ekledikten, yeniden adlandırdıktan, taşıdıktan veya kaldırdıktan sonra <strong>%2$s</strong> bölümündeki <strong>%1$s</strong> düğmesini kullanın.',
	'ACP_PAGES_FORM_DISPLAY'			=> 'Sayfayı göster',
	'ACP_PAGES_FORM_DISPLAY_EXPLAIN'	=> 'Eğer hayır olarak ayarlarsanız, sayfa erişilebiir olmayacaktır. (Not: Yöneticiler, sayfayı geliştirmeye devam ederken önizleme yapabilmeleri için özel olarak sayfaya erişebileceklerdir.)',
	'ACP_PAGES_FORM_GUESTS'				=> 'Sayfayı misafirlere göster',
	'ACP_PAGES_FORM_GUESTS_EXPLAIN'		=> 'Eğer hayır olarak ayarlarsanız, sadece kayıtlı kullanıcılar sayfaya erişebileceklerdir.',
	'ACP_PAGES_FORM_VIEW_PAGE'			=> 'Sayfa bağlantısı',
	'ACP_PAGES_TITLE_SWITCH'			=> 'Önce sayfa başlığını göster',
	'ACP_PAGES_TITLE_SWITCH_EXPLAIN'	=> 'Tarayıcılar varsayılan olarak bu sayfanın başlığını site adından sonra gösterir <samp style="white-space: nowrap">“Site Adı - Sayfa Başlığı”</samp>. Bu seçenek etkinleştirildiğinde sayfa başlığı site adından önce gösterilir <samp style="white-space: nowrap">“Sayfa Başlığı - Site Adı”</samp>.',
	'PARSE_HTML'						=> 'HTML ayrıştır',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Gezinme Çubuğu Bağlantılardan Önce',
	'NAV_BAR_LINKS_AFTER'				=> 'Gezinme Çubuğu Bağlantılardan Sonra',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Gezinme Çubuğu Menülerden Önce',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Gezinme Çubuğu Menülerden Sonra',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Sayfa Altı Zaman Diliminden Önce',
	'FOOTER_TIMEZONE_AFTER'				=> 'Sayfa Altı Zaman Diliminden Sonra',
	'FOOTER_TEAMS_BEFORE'				=> 'Sayfa Altı Takım Bağlantısından Önce',
	'FOOTER_TEAMS_AFTER'				=> 'Sayfa Altı Takım Bağlantısından Sonra',
	'QUICK_LINK_MENU_BEFORE'			=> 'Hızlı Bağlantılar Menüsünün Üstü',
	'QUICK_LINK_MENU_AFTER'				=> 'Hızlı Bağlantılar Menüsünün Altı',
));

<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Translators: Basil Taha Alhitary - www.alhitary.net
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
	'ACP_PAGES_MANAGE'					=> 'إدارة الصفحات',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'من هنا تستطيع إضافة , تعديل أو حذف الصفحات التي تريدها.',
	'ACP_PAGES_CREATE_PAGE'				=> 'إنشاء الصفحة',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'تستطيع إنشاء الصفحة التي تريدها لمنتداك باستخدام النموذج الموجود بالأسفل.',
	'ACP_PAGES_EDIT_PAGE'				=> 'تعديل الصفحة',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'تستطيع تعديل الصفحة التي تريدها لمنتداك باستخدام النموذج الموجود بالأسفل.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'العنوان',
	'ACP_PAGES_DESCRIPTION'				=> 'الشرح',
	'ACP_PAGES_ROUTE'					=> 'المسار ',
	'ACP_PAGES_TEMPLATE'				=> 'القالب',
	'ACP_PAGES_ORDER'					=> 'الترتيب',
	'ACP_PAGES_LINK'					=> 'الرابط',
	'ACP_PAGES_VIEW'					=> 'مشاهدة الصفحة',
	'ACP_PAGES_VIEW_SAVED'	=> 'عرض الصفحة المحفوظة (يفتح في علامة تبويب جديدة)',
	'ACP_PAGES_STATUS'					=> 'الحالة',
	'ACP_PAGES_ALL_STATUSES'			=> 'جميع الحالات',
	'ACP_PAGES_FILTER'					=> 'تصفية',
	'ACP_PAGES_FILTER_EMPTY'			=> 'لا توجد صفحات تطابق عوامل التصفية هذه',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'نص البحث طويل جدًا. اختصره وحاول مرة أخرى.',
	'ACP_PAGES_PUBLISHED'				=> 'منشور',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'منشور (للأعضاء فقط)',
	'ACP_PAGES_PRIVATE'					=> 'خاص',
	'ACP_PAGES_EMPTY'					=> 'لم يتم العثور على الصفحات',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'إعادة ترتيب روابط الصفحة',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'اختر موقع الرابط وانقل صفحاته بالترتيب المطلوب. تنطبق التغييرات على هذا الموقع عند الحفظ.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'قم بتعيين صفحتين على الأقل لنفس موقع الارتباط لتعيين ترتيبهما.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'لديك تغييرات غير محفوظة.',
	'ACP_PAGES_ORDER_SAVE'	=> 'حفظ ترتيب الروابط',
	'ACP_PAGES_ORDER_SAVED'	=> 'تم حفظ ترتيب روابط الصفحة.',
	'ACP_PAGES_ORDER_STALE'	=> 'روابط الصفحات أو تغير ترتيبها. قم بمراجعة القائمة الحالية وحاول مرة أخرى.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'ذاكرة التخزين المؤقت لأيقونات روابط الصفحات',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'امسح ذاكرة التخزين المؤقت للأيقونات بعد إضافة ملفات صور مخصصة لروابط الصفحات أو إعادة تسميتها أو نقلها أو إزالتها.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'مسح ذاكرة التخزين المؤقت للأيقونات',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'متأكد أنك تريد حذف هذه الصفحة ؟',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'تم حذف الصفحة بنجاح.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'لا يمكن حذف الصفحة.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'تم إضافة الصفحة بنجاح.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'تم تحديث الصفحة بنجاح.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'تعذر تعديل الصفحة.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'يجب تعبئة الحقل الفارغ',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'البيانات المُدخلة موجودة مُسبقاً.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'البيانات التي أدخلتها تحتوي على حروف غير مقبولة.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'الإعدادات',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'الوصول إلى الصفحة',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'مظهر الصفحة',
	'ACP_PAGES_LINK_SETTINGS'			=> 'روابط الصفحة',
	'ACP_PAGES_FORM_TITLE'				=> 'عنوان الصفحة ',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (مطلوب)',
	'ACP_PAGES_FORM_DESC'				=> 'وصف الصفحة ',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'يظهر في قائمة الصفحات في لوحة التحكم.',
	'ACP_PAGES_FORM_ROUTE'				=> 'اسم مسار الصفحة ',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'الجزء الأخير من عنوان URL للصفحة، مثل <samp>%1$s<strong>%2$s</strong></samp>. استخدم الحروف والأرقام والشرطات والشرطات السفلية فقط.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'masarak',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'إظهار الوصف عند تمرير المؤشر فوق الرابط',
	'ACP_PAGES_FORM_CONTENT'			=> 'المحتوى',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'معاينة المحتوى',
	'ACP_PAGES_PREVIEW_HELP'			=> 'توضح هذه المعاينة كيفية تنسيق محتوى مسودتك. لأسباب تتعلق بالأمان، تُعرض عناصر نائبة بدلاً من الصور والوسائط الخارجية، وتُعطّل الميزات التفاعلية. قد يختلف مظهر الصفحة المنشورة حسب القالب ونمط الزائر.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'وسائط مضمنة',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'جارٍ إعداد المعاينة…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'تعذر عرض المعاينة.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'المسودة أكبر من أن تُعرض في المعاينة. الحد الأقصى للمعاينة هو %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'إعادة محاولة المعاينة',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'يمكن إنشاء المحتوى باستخدام Markdown وأكواد BBCode العادية في phpBB والابتسامات والروابط التلقائية، أو يمكنك تفعيل وضع HTML. في وضع HTML، لن تعمل Markdown وأكواد BBCode والابتسامات والروابط التلقائية، ولكن يمكنك استخدام أي بنية HTML صالحة. يُرجى ملاحظة أن هذا المحتوى سيُضاف إلى قالب HTML موجود، لذلك يجب عدم تضمين وسوم DOCTYPE أو HTML أو BODY أو HEAD. ومع ذلك، يمكن استخدام جميع وسوم تنسيق HTML الأخرى، بما في ذلك IFRAME وSCRIPT وSTYLE وEMBED وVIDEO وغيرها.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'تحليل Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'الابتسامات',
	'ACP_PAGES_STATUS_LINKS'	=> 'الروابط التلقائية',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'قالب الصفحة ',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'استخدام قالب صفحة مخصص',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'اختار شكل القالب الذي سيحتوي على محتوى صفجتك. تستطيع إضافة القالب الخاص بك إلى المجلد <samp>styles/*/template</samp> على أن يكون بإسم <samp>pages_*.html</samp> ( استبدل ال* بالإسم الذي تريده ).',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'تظهر أعلاه الأنماط المثبتة التي تدعم القالب المحدد. إذا لم يدعم نمط الزائر القالب المحدد، فسيظهر له القالب الافتراضي إن كان نمطه يدعمه.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'الملف مفقود',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'جميع الأنماط المثبتة',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'غير متوفر مع أي نمط مثبت',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'لا يدعم أي نمط مثبت القالب المحفوظ. يرى الزوار القالب الافتراضي إذا كان نمطهم يدعمه. يظل اختيارك محفوظًا ما لم تختر قالبًا آخر.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'اختر قالب صفحة مدعومًا بنمط مثبت.',
	'ACP_PAGES_FORM_LINKS'				=> 'أماكن ظهور الصفحة ',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'اختر مكان ظهور الروابط لهذه الصفحة. قم بإلغاء تحديد كل مربع اختيار لإزالة جميع الروابط إلى هذه الصفحة.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'أيقونة رابط الصفحة',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'أدخل اسم أيقونة من <a href="%s" target="_blank">Font Awesome</a>. اترك الحقل فارغًا لاستخدام صورة مخصصة مطابقة أو أيقونة الصفحات الافتراضية.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'لا يوجد رمز مطابق في ورقة أنماط Font Awesome المحملة.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'استخدام صورة مخصصة',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'ابدأ اسم ملف الصورة بـ <samp>pages_</samp>، ثم أضف القيمة من حقل <strong>اسم مسار الصفحة</strong>. استخدم امتداد الملف <samp>.svg</samp> أو <samp>.png</samp> أو <samp>.gif</samp>. مثلاً، إذا كان المسار <samp>%1$s</samp>، فسمِّ ملف SVG باسم <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'ارفع الصورة إلى مجلد <samp>images/pages/all/</samp> داخل تثبيت phpBB لاستخدامها مع جميع الاستايلات. لاستخدام صورة مختلفة في استايل معيّن، ارفعها إلى <samp>images/pages/&lt;style&gt;/</samp> واستبدل <samp>&lt;style&gt;</samp> باسم مجلد ذلك الاستايل.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'بعد إضافة ملف صورة أو إعادة تسميته أو نقله أو إزالته، انتقل إلى <strong>%2$s</strong> واختر <strong>%1$s</strong> لتظهر التغييرات.',
	'ACP_PAGES_VISIBILITY'	=> 'رؤية الصفحة',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'الصفحات المنشورة متاحة للجمهور المحدد. يمكن للمسؤولين فقط عرض الصفحات الخاصة.',
	'ACP_PAGES_AUDIENCE'	=> 'من يمكنه عرض الصفحة',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'اختر من يمكنه الوصول إلى الصفحة عند نشرها.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'الجميع',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'الأعضاء المسجلون فقط',
	'ACP_PAGES_BROWSER_TITLE'	=> 'عنوان المتصفح',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'اختر تنسيق العنوان الموضح في علامات تبويب المتصفح.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'عنوان الصفحة - اسم الموقع',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'اسم الموقع - عنوان الصفحة',
	'PARSE_HTML'						=> 'تفعيل الـHTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'شريط التنقل – قبل الأسئلة الشائعة',
	'NAV_BAR_LINKS_AFTER'				=> 'شريط التنقل – بعد الأسئلة الشائعة',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'شريط التنقل – قبل مسار التنقل',
	'NAV_BAR_CRUMBS_AFTER'				=> 'شريط التنقل – بعد مسار التنقل',
	'FOOTER_TIMEZONE_BEFORE'			=> 'الشريط السفلي – قبل المنطقة الزمنية',
	'FOOTER_TIMEZONE_AFTER'				=> 'الشريط السفلي – بعد المنطقة الزمنية',
	'FOOTER_TEAMS_BEFORE'				=> 'الشريط السفلي – قبل رابط فريق الموقع',
	'FOOTER_TEAMS_AFTER'				=> 'الشريط السفلي – بعد رابط فريق الموقع',
	'QUICK_LINK_MENU_BEFORE'			=> 'الروابط السريعة – أعلى القائمة',
	'QUICK_LINK_MENU_AFTER'				=> 'الروابط السريعة – أسفل القائمة',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'شريط التنقل',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'الشريط السفلي',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'الروابط السريعة',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'مواقع أخرى',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'قبل الأسئلة الشائعة',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'بعد الأسئلة الشائعة',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'قبل مسار التنقل',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'بعد مسار التنقل',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'قبل المنطقة الزمنية',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'بعد المنطقة الزمنية',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'قبل رابط فريق الموقع',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'بعد رابط فريق الموقع',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'أعلى القائمة',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'أسفل القائمة',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'قبل حقوق النشر',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'بعد حقوق النشر',
));

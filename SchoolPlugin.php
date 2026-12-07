<?php

use Chamilo\CoreBundle\Entity\Session;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Picqer\Barcode\BarcodeGeneratorPNG;

class SchoolPlugin extends Plugin
{
    public $twig = null;
    public $params = [];
    public $user_is_logged_in = false;
    public $title = null;
    public $currentSection = null;
    public $show_sidebar = true;
    public $show_header = true;

    const TABLE_SCHOOL_REQUEST = 'plugin_school_request';
    const TABLE_SCHOOL_SETTINGS = 'plugin_school_settings';
    const TABLE_SHORTIFY_TAGS = 'plugin_shortify_tags';
    const TABLE_SHORTIFY_URL_TAGS = 'plugin_shortify_url_tags';
    const TABLE_SHORTIFY_URL = 'plugin_shortify_urls';
    const TABLE_BUYCOURSE_ITEM = 'plugin_buycourses_item';

    const TABLE_SCHOOL_ATTENDANCE_SCHEDULE = 'plugin_school_attendance_schedule';
    const TABLE_SCHOOL_ATTENDANCE_LOG = 'plugin_school_attendance_log';
    const TABLE_SCHOOL_ATTENDANCE_QR = 'plugin_school_attendance_qr_token';
    const TABLE_SCHOOL_EXTRA_PROFILE = 'plugin_school_extra_profile';

    const TABLE_SCHOOL_PAYMENT_PERIOD = 'plugin_school_payment_period';
    const TABLE_SCHOOL_PAYMENT = 'plugin_school_payment';
    const TABLE_SCHOOL_PAYMENT_DISCOUNT = 'plugin_school_payment_discount';

    const TABLE_SCHOOL_PRODUCT = 'plugin_school_product';
    const TABLE_SCHOOL_PRODUCT_SALE = 'plugin_school_product_sale';
    const TABLE_SCHOOL_PRODUCT_CATEGORY = 'plugin_school_product_category';

    const TABLE_SCHOOL_ACADEMIC_YEAR = 'plugin_school_academic_year';
    const TABLE_SCHOOL_ACADEMIC_LEVEL = 'plugin_school_academic_level';
    const TABLE_SCHOOL_ACADEMIC_GRADE = 'plugin_school_academic_grade';
    const TABLE_SCHOOL_ACADEMIC_SECTION = 'plugin_school_academic_section';
    const TABLE_SCHOOL_ACADEMIC_CLASSROOM = 'plugin_school_academic_classroom';
    const TABLE_SCHOOL_ACADEMIC_CLASSROOM_STUDENT   = 'plugin_school_academic_classroom_student';
    const TABLE_SCHOOL_ACADEMIC_CLASSROOM_AUXILIARY = 'plugin_school_academic_classroom_auxiliary';
    const TABLE_SCHOOL_ACADEMIC_CLASSROOM_COURSE    = 'plugin_school_academic_classroom_course';
    const TABLE_SCHOOL_ACADEMIC_COURSE_TEACHER      = 'plugin_school_academic_course_teacher';
    const TABLE_SCHOOL_PAYMENT_PERIOD_PRICE = 'plugin_school_payment_period_price';

    const TABLE_SCHOOL_FICHA               = 'plugin_school_ficha';
    const TABLE_SCHOOL_FICHA_HERMANO       = 'plugin_school_ficha_hermano';
    const TABLE_SCHOOL_MATRICULA           = 'plugin_school_matricula';
    const TABLE_SCHOOL_MATRICULA_PADRE     = 'plugin_school_matricula_padre';
    const TABLE_SCHOOL_MATRICULA_CONTACTO  = 'plugin_school_matricula_contacto';
    const TABLE_SCHOOL_MATRICULA_INFO           = 'plugin_school_matricula_info';
    const TABLE_SCHOOL_MATRICULA_OBSERVACION    = 'plugin_school_matricula_observacion';
    const TABLE_SCHOOL_MATRICULA_DOCS           = 'plugin_school_matricula_docs';
    const TABLE_SCHOOL_REFUND                   = 'plugin_school_refund';
    const TABLE_SCHOOL_CLASSROOM_PLAN             = 'plugin_school_classroom_plan';
    const TABLE_SCHOOL_CLASSROOM_SCHEDULE         = 'plugin_school_classroom_schedule';
    const TABLE_SCHOOL_CLASSROOM_FULLDAY          = 'plugin_school_classroom_fullday';
    const TABLE_SCHOOL_CLASSROOM_RESOURCE         = 'plugin_school_classroom_resource';
    const TABLE_SCHOOL_CLASSROOM_RESOURCE_DIST    = 'plugin_school_classroom_resource_dist';
    const TABLE_SCHOOL_ATTENDANCE_NONWORKING      = 'plugin_school_attendance_nonworking';
    const TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER   = 'plugin_school_attendance_schedule_user';
    const TABLE_SCHOOL_SUPPORT_TICKET             = 'plugin_school_support_ticket';
    const TABLE_SCHOOL_SUPPORT_MESSAGE            = 'plugin_school_support_message';
    const TABLE_SCHOOL_SUPPORT_ASSIGNEE           = 'plugin_school_support_assignee';

    const TABLE_SCHOOL_CURRICULA_AREA             = 'plugin_school_curricula_area';
    const TABLE_SCHOOL_CURRICULA_COMPETENCIA      = 'plugin_school_curricula_competencia';
    const TABLE_SCHOOL_CURRICULA_CAPACIDAD        = 'plugin_school_curricula_capacidad';
    const TABLE_SCHOOL_CURRICULA_TRANSVERSAL      = 'plugin_school_curricula_transversal';
    const TABLE_SCHOOL_CURRICULA_TRANSVERSAL_CAP  = 'plugin_school_curricula_transversal_cap';
    const TABLE_SCHOOL_CURRICULA_ENFOQUE          = 'plugin_school_curricula_enfoque';
    const TABLE_SCHOOL_CURRICULA_ENFOQUE_VALOR    = 'plugin_school_curricula_enfoque_valor';

    const TABLE_SCHOOL_ACADEMIC_PERIOD            = 'plugin_school_academic_period';

    const TABLE_SCHOOL_REGISTRO_AUXILIAR          = 'plugin_school_registro_auxiliar';
    const TABLE_SCHOOL_REGISTRO_AUX_COMPETENCIA   = 'plugin_school_registro_aux_competencia';
    const TABLE_SCHOOL_REGISTRO_AUX_CAPACIDAD     = 'plugin_school_registro_aux_capacidad';
    const TABLE_SCHOOL_REGISTRO_AUX_NOTA          = 'plugin_school_registro_aux_nota';
    const TABLE_SCHOOL_REGISTRO_AUX_ENFOQUE       = 'plugin_school_registro_aux_enfoque';

    const TEMPLATE_ZERO = 0;
    const INTERFACE_ONE = 1;
    protected function __construct()
    {
        parent::__construct(
            '1.5.0',
            'Alex Aragon <alex.aragon@tunqui.pe>',
            $this->extendAttributes([
                'tool_enable' => 'boolean',
                'activate_search' => 'boolean',
                'activate_shopping' => 'boolean',
                'email_help' => 'text',
                'enable_complete_profile' => 'boolean',
                'show_base_courses' => 'boolean',
                'show_certificates' => 'boolean',
                'show_notifications' => 'boolean',
                'show_help' => 'boolean',
                'show_previous_tab' => 'boolean',
                'show_my_aula' => 'boolean',
                'show_alerts_dropdown' => 'boolean',
                'show_back_to_portal' => 'boolean',
                'template_certificate' => [
                    'type' => 'select',
                    'options' => [
                        self::TEMPLATE_ZERO => 'Plantilla por defecto',
                        self::INTERFACE_ONE => 'Plantilla Sence',
                    ],
                ],
                'google_client_id' => 'text',
                'google_client_secret' => 'text',
                'tizaia_url' => 'text',
                'tizaia_sso_secret' => 'text',
                'tizaia_student_role' => [
                    'type' => 'select',
                    'options' => [
                        'lector' => 'Solo ver',
                        'editor' => 'Ver y editar',
                    ],
                ],
                'show_suspension_notice' => 'boolean',
                'suspension_notice_message' => 'wysiwyg',
            ])
        );

        $this->isAdminPlugin = true;

        $urlId = api_get_current_access_url_id();

        $template_paths = [
            api_get_path(SYS_PLUGIN_PATH).'school/view', // plugin folder
        ];

        $cache_folder = api_get_path(SYS_ARCHIVE_PATH).'twig/'.$urlId.'/';

        if (!is_dir($cache_folder)) {
            mkdir($cache_folder, api_get_permissions_for_new_directories(), true);
        }

        $loader = new Twig_Loader_Filesystem($template_paths);

        $isTestMode = api_get_setting('server_type') === 'test';

        if ($isTestMode) {
            $options = [
                //'cache' => api_get_path(SYS_ARCHIVE_PATH), //path to the cache folder
                'autoescape' => false,
                'debug' => true,
                'auto_reload' => true,
                'optimizations' => 0,
                // turn on optimizations with -1
                'strict_variables' => false,
                //If set to false, Twig will silently ignore invalid variables
            ];
        } else {
            $options = [
                'cache' => $cache_folder,
                //path to the cache folder
                'autoescape' => false,
                'debug' => false,
                'auto_reload' => true,
                'optimizations' => -1,
                // turn on optimizations with -1
                'strict_variables' => false,
                //If set to false, Twig will silently ignore invalid variables
            ];
        }

        $this->twig = new Twig_Environment($loader, $options);

        if ($isTestMode) {
            $this->twig->addExtension(new Twig_Extension_Debug());
        }

        // Añadir la función personalizada get_svg_icon
        $this->twig->addFunction('get_svg_icon', new Twig_SimpleFunction('get_svg_icon', [$this, 'get_svg_icon']));

        $filters = [
            'var_dump',
            'get_plugin_lang',
            'get_lang',
            'api_get_path',
            'api_get_local_time',
            'api_convert_and_format_date',
            'api_is_allowed_to_edit',
            'api_get_user_info',
            'api_get_configuration_value',
            'api_get_setting',
            'api_get_plugin_setting',
            [
                'name' => 'return_message',
                'callable' => 'Display::return_message_and_translate',
            ],
            [
                'name' => 'display_page_header',
                'callable' => 'Display::page_header_and_translate',
            ],
            [
                'name' => 'display_page_subheader',
                'callable' => 'Display::page_subheader_and_translate',
            ],
            [
                'name' => 'icon',
                'callable' => 'Display::get_icon_path',
            ],
            [
                'name' => 'img',
                'callable' => 'Display::get_image',
            ],
            [
                'name' => 'format_date',
                'callable' => 'api_format_date',
            ],
            [
                'name' => 'get_template',
                'callable' => 'api_find_template',
            ],
            [
                'name' => 'date_to_time_ago',
                'callable' => 'Display::dateToStringAgoAndLongDate',
            ],
            [
                'name' => 'remove_xss',
                'callable' => 'Security::remove_XSS',
            ]
        ];

        foreach ($filters as $filter) {
            if (is_array($filter)) {
                $this->twig->addFilter(new Twig_SimpleFilter($filter['name'], $filter['callable']));
            } else {
                $this->twig->addFilter(new Twig_SimpleFilter($filter, $filter));
            }
        }

        $this->twig->addFilter(new Twig_SimpleFilter('json_encode', 'json_encode'));

        $js_file_to_string = '';

        $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH).'school/assets/jquery/jquery.min.js').'"></script>'."\n";
        $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH).'school/assets/jquery/jquery-ui.min.js').'"></script>'."\n";
        $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH).'school/assets/popper/popper.min.js').'"></script>'."\n";
        $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH).'school/assets/bootstrap/js/bootstrap.bundle.min.js').'"></script>'."\n";
        $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH).'school/assets/jquery-easing/jquery.easing.min.js').'"></script>'."\n";

        $css[] = api_get_cdn_path(api_get_path(WEB_PUBLIC_PATH) . 'assets/jquery-ui/themes/smoothness/jquery-ui.min.css');
        $css[] = api_get_cdn_path(api_get_path(WEB_PUBLIC_PATH) . 'assets/jquery-ui/themes/smoothness/theme.css');
        $css[] = api_get_cdn_path(api_get_path(WEB_PUBLIC_PATH) . 'assets/jqueryui-timepicker-addon/dist/jquery-ui-timepicker-addon.min.css');
        $css[] = api_get_cdn_path(api_get_path(WEB_PUBLIC_PATH) . 'assets/select2/dist/css/select2.min.css');
        $css[] = api_get_cdn_path(api_get_path(WEB_PLUGIN_PATH) . 'school/css/style.css');

        $css_file_to_string = null;
        foreach ($css as $file) {
            $css_file_to_string .= api_get_css($file);
        }

        $this->set_js_files();

        // Setting system variables
        $this->set_system_parameters();
        $this->set_user_parameters();
        //$this->setSidebar();
        $this->assign('flash_messages', Display::getFlashToString());
        Display::cleanFlashMessages();
        $breadCrumb = $this->getBreadCrumb();

        $vendor = api_get_path(WEB_PLUGIN_PATH).'school/assets/';
        $imageFolder = api_get_path(WEB_PLUGIN_PATH).'school/img/icons/';

        $this->assign('administrator_mail', api_get_setting('emailAdministrator'));
        $this->assign('breadcrumb', $breadCrumb);
        $this->assign('image_url', $imageFolder);
        $this->assign('assets', $vendor);
        $this->assign('js_files', $js_file_to_string);
        $this->assign('css_files', $css_file_to_string);
        $this->assign('logout_link', api_get_path(WEB_PATH).'index.php?logout=logout&uid='.api_get_user_id());

    }

    /**
     * @param array $attributes Los atributos iniciales.
     * @return array Los atributos modificados.
     */
    private function extendAttributes(array $attributes): array
    {
        return $attributes;
    }

    public function isShowSidebar(): bool
    {
        return $this->show_sidebar;
    }

    public function setShowSidebar($show_sidebar = true): void
    {
        $this->show_sidebar = $show_sidebar;
        $this->assign('show_sidebar', $this->show_sidebar);
    }

    public function isShowHeader(): bool
    {
        return $this->show_header;
    }

    public function setShowHeader($show_header = true): void
    {
        $this->show_header = $show_header;
        $this->assign('show_header', $this->show_header);
    }

    /**
     * @return mixed
     */
    public function getCurrentSection()
    {
        return $this->currentSection;
    }

    /**
     * @param mixed $currentSection
     */
    public function setCurrentSection($currentSection): void
    {
        $this->currentSection = $currentSection;
    }


    /**
     * @param null $title
     */
    public function setTitle($title): void
    {
        $this->title = $title;
        $this->assign('title_string', $this->title);

    }

    /**
     * @param null $form
     */
    public function setFilter($form): void
    {
        $this->assign('form_filter', $form);

    }

    public function set_js_extras($htmlExtras): string
    {
        $extraHeaders = '';
        if (isset($htmlExtras) && $htmlExtras) {
            foreach ($htmlExtras as &$this_html_head) {
                $extraHeaders .= $this_html_head."\n";
            }
        }
        return $extraHeaders;
    }
    public function set_js_files(): void
    {
        global $disable_js_and_css_files, $htmlHeadXtra;
        $isoCode = api_get_language_isocode();
        $selectLink = 'bootstrap-select/dist/js/i18n/defaults-'.$isoCode.'_'.strtoupper($isoCode).'.min.js';

        if ($isoCode == 'en') {
            $selectLink = 'bootstrap-select/dist/js/i18n/defaults-'.$isoCode.'_US.min.js';
        }
        // JS files
        $js_files = [
            'chosen/chosen.jquery.min.js',
            'mediaelement/plugins/vrview/vrview.js',
            'mediaelement/plugins/markersrolls/markersrolls.min.js',
        ];

        if (api_get_setting('accessibility_font_resize') === 'true') {
            $js_files[] = 'fontresize.js';
        }

        $js_file_to_string = '';
        $bowerJsFiles = [
            'modernizr/modernizr.js',
            'jqueryui-touch-punch/jquery.ui.touch-punch.min.js',
            'moment/min/moment-with-locales.js',
            'bootstrap-daterangepicker/daterangepicker.js',
            'jquery-timeago/jquery.timeago.js',
            'mediaelement/build/mediaelement-and-player.min.js',
            'jqueryui-timepicker-addon/dist/jquery-ui-timepicker-addon.min.js',
            'image-map-resizer/js/imageMapResizer.min.js',
            'jquery.scrollbar/jquery.scrollbar.min.js',
            'readmore-js/readmore.min.js',
            'bootstrap-select/dist/js/bootstrap-select.min.js',
            $selectLink,
            'select2/dist/js/select2.min.js',
            "select2/dist/js/i18n/$isoCode.js",
            'js-cookie/src/js.cookie.js',
        ];

        $features = api_get_configuration_value('video_features');
        if (!empty($features) && isset($features['features'])) {
            foreach ($features['features'] as $feature) {
                if ($feature === 'vrview') {
                    continue;
                }
                $js_files[] = "mediaelement/plugins/$feature/$feature.min.js";
            }
        }

        if (CHAMILO_LOAD_WYSIWYG === true) {
            $bowerJsFiles[] = 'ckeditor/ckeditor.js';
        }

        if (api_get_setting('include_asciimathml_script') === 'true') {
            $bowerJsFiles[] = 'MathJax/MathJax.js?config=TeX-MML-AM_HTMLorMML';
        }

        // If not English and the language is supported by timepicker, localize
        $assetsPath = api_get_path(SYS_PUBLIC_PATH).'assets/';
        if ($isoCode != 'en') {
            if (is_file($assetsPath.'jqueryui-timepicker-addon/dist/i18n/jquery-ui-timepicker-'.$isoCode.'.js') && is_file($assetsPath.'jquery-ui/ui/minified/i18n/datepicker-'.$isoCode.'.min.js')) {
                $bowerJsFiles[] = 'jqueryui-timepicker-addon/dist/i18n/jquery-ui-timepicker-'.$isoCode.'.js';
                $bowerJsFiles[] = 'jquery-ui/ui/minified/i18n/datepicker-'.$isoCode.'.min.js';
            }
        }

        foreach ($bowerJsFiles as $file) {
            $js_file_to_string .= '<script src="'.api_get_cdn_path(api_get_path(WEB_PUBLIC_PATH).'assets/'.$file).'"></script>'."\n";
        }

        foreach ($js_files as $file) {
            $js_file_to_string .= api_get_js($file);
        }

        if (!$disable_js_and_css_files) {
            $this->assign('js_file_to_string', $js_file_to_string);

            $extraHeaders = '<script>var _p = '.json_encode($this->getWebPaths(), JSON_PRETTY_PRINT).'</script>';
            // Adding jquery ui by default
            $extraHeaders .= api_get_jquery_ui_js();
            if (isset($htmlHeadXtra) && $htmlHeadXtra) {
                foreach ($htmlHeadXtra as &$this_html_head) {
                    $extraHeaders .= $this_html_head."\n";
                }
            }
            $ajax = api_get_path(WEB_AJAX_PATH);
            $courseId = api_get_course_id();
            if (empty($courseId)) {
                $courseLogoutCode = '
                <script>
                function courseLogout() {
                }
                </script>';
            } else {
                $courseLogoutCode = "
                <script>
                var logOutUrl = '".$ajax."course.ajax.php?a=course_logout&".api_get_cidreq()."';
                function courseLogout() {
                    $.ajax({
                        async : false,
                        url: logOutUrl,
                        success: function (data) {
                            return 1;
                        }
                    });
                }
                </script>";
            }

            $extraHeaders .= $courseLogoutCode;
            $this->assign('extra_headers', $extraHeaders);
            $this->assign('favicon', self::get_favicon('favicon'));
            $this->assign('favicon_type', self::get_favicon_type());
        }
    }

    public function get_favicon($iconName): string
    {
        $uploadedPng = __DIR__ . '/uploads/favicon.png';
        if (file_exists($uploadedPng)) {
            return api_get_path(WEB_PLUGIN_PATH) . 'school/uploads/favicon.png';
        }
        $icon_path = __DIR__ . '/img/icons/' . $iconName . '.svg';
        if (file_exists($icon_path)) {
            return api_get_path(WEB_PLUGIN_PATH) . 'school/img/icons/' . $iconName . '.svg';
        }
        return '';
    }

    public function get_favicon_type(): string
    {
        $uploadedPng = __DIR__ . '/uploads/favicon.png';
        return file_exists($uploadedPng) ? 'image/png' : 'image/svg+xml';
    }
    public function get_svg_icon($iconName, $altText = '', $size = 64, $responsive = false, $type = 'svg'): string
    {
        $icon_path = __DIR__ . '/img/icons/' . $iconName . '.' . $type;
        if (file_exists($icon_path)) {
            $iconPathWeb = api_get_path(WEB_PLUGIN_PATH).'school/img/icons/' . $iconName . '.' . $type;
            $attrib = null;
            if(!$responsive){
                $attrib = ['width' => $size, 'height' => $size, 'class' => 'img-fluid'];
            } else {
                $attrib = ['width' => $size, 'height' => $size];
            }
            $img = Display::img($iconPathWeb,$altText, $attrib);
        } else {
            $img = '<!-- Icono no encontrado -->';
        }
        return $img;
    }
    public function display_logo(): string
    {
        $theme = api_get_visual_theme();
        $themeDir = Template::getThemeDir($theme);
        $customLogoPathSvg = $themeDir."images/header-logo-vector.svg";
        $logoPath = api_get_path(WEB_CSS_PATH).$customLogoPathSvg;
        //var_dump($logoPath);
        $institution = api_get_setting('Institution');
        $siteName = api_get_setting('siteName');
        //$logoPath = ChamiloApi::getPlatformLogoPath();
        $imageAttributes = [
            'title' => $siteName,
            'class' => 'logo-site',
            'id' => 'header-logo',
        ];
        return Display::img($logoPath, $institution, $imageAttributes);
    }

    public function display_logo_icon(): string
    {
        $theme = api_get_visual_theme();
        $themeDir = Template::getThemeDir($theme);
        $customLogoPathSvg = $themeDir."images/header-logo-icon.svg";
        $logoPath = api_get_path(WEB_CSS_PATH).$customLogoPathSvg;
        $institution = api_get_setting('Institution');
        $siteName = api_get_setting('siteName');
        $imageAttributes = [
            'title' => $siteName,
            'class' => 'logo-site',
            'id' => 'header-icon',
        ];
        return Display::img($logoPath, $institution, $imageAttributes);
    }

    private function getWebPaths(): array
    {
        $queryString = empty($_SERVER['QUERY_STRING']) ? '' : $_SERVER['QUERY_STRING'];
        $requestURI = empty($_SERVER['REQUEST_URI']) ? '' : $_SERVER['REQUEST_URI'];

        return [
            'web' => api_get_path(WEB_PATH),
            'web_url' => api_get_web_url(),
            'web_relative' => api_get_path(REL_PATH),
            'web_course' => api_get_path(WEB_COURSE_PATH),
            'web_main' => api_get_path(WEB_CODE_PATH),
            'web_css' => api_get_path(WEB_CSS_PATH),
            /*'web_css_theme' => api_get_path(WEB_CSS_PATH),*/
            'web_ajax' => api_get_path(WEB_AJAX_PATH),
            'web_img' => api_get_path(WEB_IMG_PATH),
            'web_plugin' => api_get_path(WEB_PLUGIN_PATH),
            'web_lib' => api_get_path(WEB_LIBRARY_PATH),
            'web_upload' => api_get_path(WEB_UPLOAD_PATH),
            'web_self' => api_get_self(),
            'self_basename' => basename(api_get_self()),
            'web_query_vars' => api_htmlentities($queryString),
            'web_self_query_vars' => api_htmlentities($requestURI),
            'web_cid_query' => api_get_cidreq(),
            'web_rel_code' => api_get_path(REL_CODE_PATH),
        ];
    }

    public function set_system_parameters(): void
    {
        // Get the interface language from global.inc.php
        global $language_interface;

        $_s = [
            'software_name' => api_get_configuration_value('software_name'),
            'system_version' => api_get_configuration_value('system_version'),
            'site_name' => api_get_setting('siteName'),
            'institution' => api_get_setting('Institution'),
            'institution_url' => api_get_setting('InstitutionUrl'),
            'date' => api_format_date('now', DATE_FORMAT_LONG),
            'timezone' => api_get_timezone(),
            'gamification_mode' => api_get_setting('gamification_mode'),
            'language_interface' => $language_interface,
        ];
        $this->assign('_p', $this->getWebPaths());
        $this->assign('_s', $_s);
    }

    private function set_user_parameters(): void
    {
        $user_info = [];
        $user_info['logged'] = 0;
        $this->user_is_logged_in = false;
        if (api_user_is_login()) {
            $user_info = api_get_user_info(api_get_user_id(), true, false,true, true);
            $user_info['logged'] = 1;

            $user_info['is_admin'] = 0;
            if (api_is_platform_admin()) {
                $user_info['is_admin'] = 1;
            }

            $user_info['messages_count'] = MessageManager::getCountNewMessages();
            $this->user_is_logged_in = true;
        }
        // Setting the $_u array that could be use in any template
        $this->assign('_u', $user_info);
    }

    /**
     * @return string
     */
    public function getToolTitle(): string
    {
        $title = $this->get_lang('tool_title');

        if (!empty($title)) {
            return $title;
        }

        return $this->get_title();
    }

    /**
     * @return SchoolPlugin
     */
    public static function create(): SchoolPlugin
    {
        static $result = null;

        return $result ? $result : $result = new self();
    }

    public function install()
    {
        $sql = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_REQUEST." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            title VARCHAR(250) NULL,
            board_id INT NULL NOT NULL,
            phase_id INT NULL NOT NULL,
            description MEDIUMTEXT NULL,
            session_id INT NULL NOT NULL,
            start_time DATETIME NULL,
            end_time DATETIME NULL,
            activate INT
        )";
        Database::query($sql);

        $sql2 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_SETTINGS." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            variable VARCHAR(255) NOT NULL,
            value TEXT NULL,
            UNIQUE KEY unique_variable (variable)
        )";
        Database::query($sql2);

        $sql3 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            entry_time TIME NOT NULL,
            late_time TIME NOT NULL,
            exit_time TIME NULL,
            days VARCHAR(20) NOT NULL DEFAULT '0',
            applies_to VARCHAR(255) NOT NULL DEFAULT 'all',
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sql3);

        $sql4 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ATTENDANCE_LOG." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            user_id INT NOT NULL,
            schedule_id INT unsigned NULL,
            check_in DATETIME NOT NULL,
            status ENUM('on_time','late','absent') NOT NULL DEFAULT 'on_time',
            method ENUM('qr','manual') NOT NULL DEFAULT 'manual',
            registered_by INT NULL,
            date DATE NOT NULL,
            notes TEXT NULL,
            created_at DATETIME NOT NULL,
            UNIQUE KEY unique_user_date (user_id, date)
        )";
        Database::query($sql4);

        $sql5 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ATTENDANCE_QR." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            token VARCHAR(64) NOT NULL,
            date DATE NOT NULL,
            created_by INT NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at DATETIME NOT NULL,
            UNIQUE KEY unique_token (token)
        )";
        Database::query($sql5);

        $sql6 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_EXTRA_PROFILE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            user_id INT NOT NULL,
            document_type ENUM('DNI','CE','PASAPORTE','OTRO') NOT NULL DEFAULT 'DNI',
            document_number VARCHAR(50) NULL,
            birthdate DATE NULL,
            address VARCHAR(500) NULL,
            address_reference VARCHAR(255) NULL,
            phone VARCHAR(50) NULL,
            district VARCHAR(100) NULL,
            province VARCHAR(100) NULL,
            region VARCHAR(100) NULL,
            updated_at DATETIME NULL,
            UNIQUE KEY unique_user (user_id)
        )";
        Database::query($sql6);

        // Migration: add new columns to extra_profile (v2)
        $extraTable = Database::get_main_table(self::TABLE_SCHOOL_EXTRA_PROFILE);
        foreach ([
            'sexo'             => "ENUM('F','M') NULL AFTER region",
            'nacionalidad'     => "VARCHAR(50) NULL DEFAULT 'Peruana' AFTER sexo",
            'tipo_sangre'      => "VARCHAR(5) NULL AFTER nacionalidad",
            'peso'             => "DECIMAL(5,2) NULL AFTER tipo_sangre",
            'estatura'         => "DECIMAL(4,2) NULL AFTER peso",
            'niveles_docente'  => "VARCHAR(100) NULL AFTER estatura",
            'working_days'     => "VARCHAR(50) NULL AFTER niveles_docente",
        ] as $col => $def) {
            $chk = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$extraTable' AND COLUMN_NAME = '$col'");
            if (Database::num_rows($chk) === 0) {
                Database::query("ALTER TABLE $extraTable ADD COLUMN $col $def");
            }
        }

        // Payment tables
        $sql7p = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PAYMENT_PERIOD." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            year SMALLINT NOT NULL,
            admission_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            enrollment_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            monthly_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            months VARCHAR(100) NOT NULL DEFAULT '',
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sql7p);

        // Add admission_amount column if not exists (migration)
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $colCheck = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$periodTable' AND COLUMN_NAME = 'admission_amount'");
        if (Database::num_rows($colCheck) === 0) {
            Database::query("ALTER TABLE $periodTable ADD COLUMN admission_amount DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER year");
        }

        $sql8p = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PAYMENT." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            period_id INT unsigned NOT NULL,
            user_id INT NOT NULL,
            type ENUM('admission','enrollment','monthly') NOT NULL,
            month TINYINT NULL,
            amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            discount DECIMAL(10,2) NOT NULL DEFAULT 0,
            original_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            payment_date DATE NULL,
            payment_method VARCHAR(50) NULL,
            reference VARCHAR(255) NULL,
            receipt_number VARCHAR(20) NULL,
            voucher VARCHAR(255) NULL,
            notes TEXT NULL,
            status ENUM('paid','pending','partial') NOT NULL DEFAULT 'pending',
            registered_by INT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NULL,
            UNIQUE KEY unique_payment (period_id, user_id, type, month)
        )";
        Database::query($sql8p);

        // Add receipt_number and voucher columns if not exists (migration)
        $payTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $col8m = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$payTable' AND COLUMN_NAME = 'receipt_number'");
        if (Database::num_rows($col8m) === 0) {
            Database::query("ALTER TABLE $payTable ADD COLUMN receipt_number VARCHAR(20) NULL AFTER reference");
        }
        $col8v = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$payTable' AND COLUMN_NAME = 'voucher'");
        if (Database::num_rows($col8v) === 0) {
            Database::query("ALTER TABLE $payTable ADD COLUMN voucher VARCHAR(255) NULL AFTER receipt_number");
        }

        // Add admission to type ENUM (migration)
        @Database::query("ALTER TABLE $payTable MODIFY type ENUM('admission','enrollment','monthly') NOT NULL");

        $sql9p = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PAYMENT_DISCOUNT." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            period_id INT unsigned NOT NULL,
            user_id INT NOT NULL,
            discount_type ENUM('percentage','fixed') NOT NULL DEFAULT 'fixed',
            discount_value DECIMAL(10,2) NOT NULL DEFAULT 0,
            applies_to ENUM('admission','enrollment','monthly','all') NOT NULL DEFAULT 'all',
            reason VARCHAR(255) NULL,
            excluded_months VARCHAR(100) NULL,
            created_by INT NOT NULL,
            created_at DATETIME NOT NULL
        )";
        Database::query($sql9p);

        // Migration: add excluded_months column to existing discount tables
        $discountTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);
        $colExcluded = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$discountTable' AND COLUMN_NAME = 'excluded_months'");
        if (Database::num_rows($colExcluded) === 0) {
            Database::query("ALTER TABLE $discountTable ADD COLUMN excluded_months VARCHAR(100) NULL AFTER reason");
        }

        // Product tables
        $sqlProdCat = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PRODUCT_CATEGORY." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlProdCat);

        $sqlProd1 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PRODUCT." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT NULL,
            price DECIMAL(10,2) NOT NULL DEFAULT 0,
            category_id INT unsigned NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlProd1);

        // Migration: rename category to category_id if needed
        $prodTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $colCat = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$prodTable' AND COLUMN_NAME = 'category'");
        if (Database::num_rows($colCat) > 0) {
            Database::query("ALTER TABLE $prodTable DROP COLUMN category");
        }
        $colCatId = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$prodTable' AND COLUMN_NAME = 'category_id'");
        if (Database::num_rows($colCatId) === 0) {
            Database::query("ALTER TABLE $prodTable ADD COLUMN category_id INT unsigned NULL AFTER price");
        }

        $sqlProd2 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PRODUCT_SALE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            product_id INT unsigned NOT NULL,
            user_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            unit_price DECIMAL(10,2) NOT NULL DEFAULT 0,
            discount DECIMAL(10,2) NOT NULL DEFAULT 0,
            total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            payment_method VARCHAR(50) NULL,
            reference VARCHAR(255) NULL,
            receipt_number VARCHAR(20) NULL,
            notes TEXT NULL,
            status ENUM('paid','pending') NOT NULL DEFAULT 'paid',
            registered_by INT NULL,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlProd2);

        // Migrate applies_to column from ENUM to VARCHAR if needed
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $sql7 = "ALTER TABLE $scheduleTable MODIFY applies_to VARCHAR(255) NOT NULL DEFAULT 'all'";
        @Database::query($sql7);

        // Migrate old values: 'staff' -> 'teacher,secretary,auxiliary', 'students' -> 'student'
        $sql8 = "UPDATE $scheduleTable SET applies_to = 'teacher,secretary,auxiliary' WHERE applies_to = 'staff'";
        @Database::query($sql8);
        $sql9 = "UPDATE $scheduleTable SET applies_to = 'student' WHERE applies_to = 'students'";
        @Database::query($sql9);

        // Migration: add attachment column to attendance_log if not exists
        $attLogTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $colAttach = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$attLogTable' AND COLUMN_NAME = 'attachment'");
        if (Database::num_rows($colAttach) === 0) {
            Database::query("ALTER TABLE $attLogTable ADD COLUMN attachment VARCHAR(255) NULL AFTER notes");
        }

        // Academic tables
        $sqlAcad1 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_YEAR." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            year SMALLINT NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlAcad1);

        $sqlAcad2 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_LEVEL." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            order_index TINYINT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlAcad2);

        $sqlAcad3 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_GRADE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            level_id INT unsigned NOT NULL,
            name VARCHAR(100) NOT NULL,
            order_index TINYINT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlAcad3);

        $sqlAcad4 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_SECTION." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            name VARCHAR(50) NOT NULL,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlAcad4);

        $sqlAcad5 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_CLASSROOM." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            academic_year_id INT unsigned NOT NULL,
            grade_id INT unsigned NOT NULL,
            section_id INT unsigned NOT NULL,
            tutor_id INT NULL,
            capacity INT NOT NULL DEFAULT 30,
            active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL,
            UNIQUE KEY unique_classroom (academic_year_id, grade_id, section_id)
        )";
        Database::query($sqlAcad5);

        $sqlAcad6 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_STUDENT." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            classroom_id INT unsigned NOT NULL,
            user_id INT NOT NULL,
            enrolled_at DATETIME NOT NULL,
            UNIQUE KEY unique_student (classroom_id, user_id)
        )";
        Database::query($sqlAcad6);

        // Payment period pricing by level/grade
        $sqlPrice = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_PAYMENT_PERIOD_PRICE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            period_id INT unsigned NOT NULL,
            level_id INT unsigned NOT NULL,
            grade_id INT unsigned NULL,
            admission_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            enrollment_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            monthly_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            UNIQUE KEY unique_price (period_id, level_id, grade_id)
        )";
        Database::query($sqlPrice);

        // =====================================================================
        // FICHA (datos personales permanentes del alumno)
        // =====================================================================
        $sqlFicha = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_FICHA." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            user_id INT NULL,
            apellido_paterno VARCHAR(100) NULL,
            apellido_materno VARCHAR(100) NULL,
            nombres VARCHAR(100) NOT NULL DEFAULT '',
            sexo ENUM('F','M') NULL,
            dni VARCHAR(20) NULL,
            tipo_documento VARCHAR(20) NULL,
            tipo_sangre VARCHAR(5) NULL,
            fecha_nacimiento DATE NULL,
            nacionalidad VARCHAR(50) NULL DEFAULT 'Peruana',
            peso DECIMAL(5,2) NULL,
            estatura DECIMAL(4,2) NULL,
            domicilio VARCHAR(255) NULL,
            region VARCHAR(10) NULL,
            provincia VARCHAR(10) NULL,
            distrito VARCHAR(10) NULL,
            tiene_alergias TINYINT(1) NOT NULL DEFAULT 0,
            alergias_detalle VARCHAR(255) NULL,
            usa_lentes TINYINT(1) NOT NULL DEFAULT 0,
            tiene_discapacidad TINYINT(1) NOT NULL DEFAULT 0,
            discapacidad_detalle VARCHAR(255) NULL,
            ie_procedencia VARCHAR(150) NULL,
            motivo_traslado TEXT NULL,
            foto VARCHAR(255) NULL,
            created_by INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NULL,
            UNIQUE KEY unique_ficha_user (user_id)
        )";
        Database::query($sqlFicha);

        // =====================================================================
        // MATRÍCULA (datos anuales variables)
        // =====================================================================
        $sqlMat1 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_MATRICULA." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            academic_year_id INT unsigned NULL,
            grade_id INT unsigned NULL,
            estado ENUM('ACTIVO','RETIRADO') NOT NULL DEFAULT 'ACTIVO',
            tipo_ingreso ENUM('NUEVO_INGRESO','REINGRESO','CONTINUACION') NOT NULL DEFAULT 'NUEVO_INGRESO',
            created_by INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NULL,
            UNIQUE KEY unique_ficha_year (ficha_id, academic_year_id)
        )";
        Database::query($sqlMat1);

        // =====================================================================
        // MIGRATION: plugin_school_matricula → plugin_school_ficha + new matricula
        // =====================================================================
        $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable   = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);

        // Detect if this is a legacy install needing migration
        // (legacy has personal columns like 'nombres' in plugin_school_matricula)
        $chkNombres = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$matTable' AND COLUMN_NAME = 'nombres'");
        $isLegacy = Database::num_rows($chkNombres) > 0;

        if ($isLegacy) {
            // --- Legacy schema migrations still needed on old matricula table ---
            // Rename old nombres_apellidos → nombres
            $colOld = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$matTable' AND COLUMN_NAME = 'nombres_apellidos'");
            if (Database::num_rows($colOld) > 0) {
                Database::query("ALTER TABLE $matTable CHANGE nombres_apellidos nombres VARCHAR(100) NOT NULL DEFAULT ''");
            }
            // Ensure all personal columns exist before migration
            foreach ([
                'apellido_paterno' => "VARCHAR(100) NULL AFTER tipo_ingreso",
                'apellido_materno' => "VARCHAR(100) NULL AFTER apellido_paterno",
                'region'           => "VARCHAR(10) NULL AFTER domicilio",
                'provincia'        => "VARCHAR(10) NULL AFTER region",
                'distrito'         => "VARCHAR(10) NULL AFTER provincia",
                'academic_year_id' => "INT unsigned NULL AFTER user_id",
                'estado'           => "ENUM('ACTIVO','RETIRADO') NOT NULL DEFAULT 'ACTIVO' AFTER academic_year_id",
                'foto'             => "VARCHAR(255) NULL AFTER dni",
                'tipo_documento'   => "VARCHAR(20) NULL AFTER dni",
            ] as $col => $def) {
                $chk = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$matTable' AND COLUMN_NAME = '$col'");
                if (Database::num_rows($chk) === 0) {
                    Database::query("ALTER TABLE $matTable ADD COLUMN $col $def");
                }
            }
            // Extend tipo_ingreso ENUM
            $chkEnum = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$matTable' AND COLUMN_NAME = 'tipo_ingreso' AND COLUMN_TYPE LIKE '%CONTINUACION%'");
            if (Database::num_rows($chkEnum) === 0) {
                Database::query("ALTER TABLE $matTable MODIFY tipo_ingreso ENUM('NUEVO_INGRESO','REINGRESO','CONTINUACION') NOT NULL DEFAULT 'NUEVO_INGRESO'");
            }

            // Check if ficha_id already added to matricula (migration already ran partially)
            $chkFichaId = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$matTable' AND COLUMN_NAME = 'ficha_id'");
            if (Database::num_rows($chkFichaId) === 0) {
                // Add ficha_id column to matricula
                Database::query("ALTER TABLE $matTable ADD COLUMN ficha_id INT unsigned NULL AFTER id");

                // Build fichas from existing matricula rows
                $userFichaMap = [];
                $allMat = Database::query("SELECT * FROM $matTable ORDER BY id ASC");
                while ($row = Database::fetch_array($allMat, 'ASSOC')) {
                    $uid = isset($row['user_id']) && $row['user_id'] ? (int) $row['user_id'] : null;
                    if ($uid !== null && isset($userFichaMap[$uid])) {
                        $fichaId = $userFichaMap[$uid];
                    } else {
                        $fichaParams = [
                            'user_id'              => $uid,
                            'apellido_paterno'     => $row['apellido_paterno'] ?? null,
                            'apellido_materno'     => $row['apellido_materno'] ?? null,
                            'nombres'              => $row['nombres'] ?? '',
                            'sexo'                 => $row['sexo'] ?? null,
                            'dni'                  => $row['dni'] ?? null,
                            'tipo_documento'       => $row['tipo_documento'] ?? null,
                            'tipo_sangre'          => $row['tipo_sangre'] ?? null,
                            'fecha_nacimiento'     => $row['fecha_nacimiento'] ?? null,
                            'nacionalidad'         => $row['nacionalidad'] ?? 'Peruana',
                            'peso'                 => isset($row['peso']) && $row['peso'] !== '' ? (float) $row['peso'] : null,
                            'estatura'             => isset($row['estatura']) && $row['estatura'] !== '' ? (float) $row['estatura'] : null,
                            'domicilio'            => $row['domicilio'] ?? null,
                            'region'               => $row['region'] ?? null,
                            'provincia'            => $row['provincia'] ?? null,
                            'distrito'             => $row['distrito'] ?? null,
                            'tiene_alergias'       => (int) ($row['tiene_alergias'] ?? 0),
                            'alergias_detalle'     => $row['alergias_detalle'] ?? null,
                            'usa_lentes'           => (int) ($row['usa_lentes'] ?? 0),
                            'tiene_discapacidad'   => (int) ($row['tiene_discapacidad'] ?? 0),
                            'discapacidad_detalle' => $row['discapacidad_detalle'] ?? null,
                            'ie_procedencia'       => $row['ie_procedencia'] ?? null,
                            'motivo_traslado'      => $row['motivo_traslado'] ?? null,
                            'foto'                 => $row['foto'] ?? null,
                            'created_by'           => (int) ($row['created_by'] ?? 0),
                            'created_at'           => $row['created_at'],
                            'updated_at'           => $row['updated_at'] ?? null,
                        ];
                        $fichaId = (int) Database::insert($fichaTable, $fichaParams);
                        if ($uid !== null && $fichaId > 0) {
                            $userFichaMap[$uid] = $fichaId;
                        }
                    }
                    if ($fichaId > 0) {
                        Database::query("UPDATE $matTable SET ficha_id = $fichaId WHERE id = " . (int) $row['id']);
                    }
                }

                // Migrate padre table: add ficha_id, populate, deduplicate
                $padreTable = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA_PADRE);
                $chkPF = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$padreTable' AND COLUMN_NAME = 'ficha_id'");
                if (Database::num_rows($chkPF) === 0) {
                    Database::query("ALTER TABLE $padreTable ADD COLUMN ficha_id INT unsigned NULL AFTER id");
                    Database::query("UPDATE $padreTable p JOIN $matTable m ON m.id = p.matricula_id SET p.ficha_id = m.ficha_id WHERE m.ficha_id IS NOT NULL");
                    Database::query("DELETE p1 FROM $padreTable p1
                        JOIN $padreTable p2 ON p2.ficha_id = p1.ficha_id AND p2.parentesco = p1.parentesco AND p2.id > p1.id
                        WHERE p1.ficha_id IS NOT NULL");
                }

                // Migrate contacto table
                $contactoTable = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA_CONTACTO);
                $chkCF = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$contactoTable' AND COLUMN_NAME = 'ficha_id'");
                if (Database::num_rows($chkCF) === 0) {
                    Database::query("ALTER TABLE $contactoTable ADD COLUMN ficha_id INT unsigned NULL AFTER id");
                    Database::query("UPDATE $contactoTable c JOIN $matTable m ON m.id = c.matricula_id SET c.ficha_id = m.ficha_id WHERE m.ficha_id IS NOT NULL");
                    Database::query("DELETE c1 FROM $contactoTable c1
                        JOIN $contactoTable c2 ON c2.ficha_id = c1.ficha_id AND c2.id > c1.id
                        WHERE c1.ficha_id IS NOT NULL");
                }

                // Migrate info table
                $infoTable = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA_INFO);
                $chkIF = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$infoTable' AND COLUMN_NAME = 'ficha_id'");
                if (Database::num_rows($chkIF) === 0) {
                    Database::query("ALTER TABLE $infoTable ADD COLUMN ficha_id INT unsigned NULL AFTER id");
                    Database::query("UPDATE $infoTable i JOIN $matTable m ON m.id = i.matricula_id SET i.ficha_id = m.ficha_id WHERE m.ficha_id IS NOT NULL");
                    Database::query("DELETE i1 FROM $infoTable i1
                        JOIN $infoTable i2 ON i2.ficha_id = i1.ficha_id AND i2.id > i1.id
                        WHERE i1.ficha_id IS NOT NULL");
                }

                // Add ficha_id column to padre/contacto/info for new-install path
                foreach ([
                    self::TABLE_SCHOOL_MATRICULA_PADRE    => $padreTable,
                    self::TABLE_SCHOOL_MATRICULA_CONTACTO => $contactoTable,
                    self::TABLE_SCHOOL_MATRICULA_INFO     => $infoTable,
                ] as $constName => $tbl) {
                    $chk = Database::query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '$tbl' AND COLUMN_NAME = 'ficha_id'");
                    if (Database::num_rows($chk) === 0) {
                        Database::query("ALTER TABLE $tbl ADD COLUMN ficha_id INT unsigned NULL AFTER id");
                    }
                }
            }
        }

        $sqlMat2 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_MATRICULA_PADRE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            matricula_id INT unsigned NULL,
            parentesco ENUM('MADRE','PADRE') NOT NULL,
            apellidos VARCHAR(100) NULL,
            nombres VARCHAR(100) NULL,
            celular VARCHAR(15) NULL,
            ocupacion VARCHAR(100) NULL,
            dni VARCHAR(20) NULL,
            edad TINYINT unsigned NULL,
            religion VARCHAR(50) NULL,
            tipo_parto ENUM('CESAREA','NORMAL') NULL,
            vive_con_menor TINYINT(1) NULL
        )";
        Database::query($sqlMat2);

        $sqlMat3 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_MATRICULA_CONTACTO." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            matricula_id INT unsigned NULL,
            nombre_contacto VARCHAR(150) NULL,
            telefono VARCHAR(15) NULL,
            direccion VARCHAR(255) NULL
        )";
        Database::query($sqlMat3);

        $sqlMat4 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_MATRICULA_INFO." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            matricula_id INT unsigned NULL,
            encargados_cuidado VARCHAR(255) NULL,
            familiar_en_institucion VARCHAR(150) NULL,
            observaciones TEXT NULL,
            UNIQUE KEY unique_mat_info (ficha_id)
        )";
        Database::query($sqlMat4);

        $sqlMat5 = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_FICHA_HERMANO." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            hermano_user_id INT unsigned NOT NULL,
            UNIQUE KEY uk_ficha_hermano (ficha_id, hermano_user_id)
        )";
        Database::query($sqlMat5);

        $sqlObs = "CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_MATRICULA_OBSERVACION." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ficha_id INT unsigned NOT NULL,
            titulo VARCHAR(255) NULL,
            observacion TEXT NULL,
            created_at DATETIME NOT NULL
        )";
        Database::query($sqlObs);

        // Migration: add section_id to plugin_school_matricula if not present
        $matTableName = self::TABLE_SCHOOL_MATRICULA;
        $colCheckSection = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$matTableName'
               AND COLUMN_NAME = 'section_id'"
        );
        $colRowSection = Database::fetch_array($colCheckSection, 'ASSOC');
        if ((int) ($colRowSection['cnt'] ?? 0) === 0) {
            Database::query("ALTER TABLE $matTableName ADD COLUMN section_id INT unsigned NULL AFTER grade_id");
        }

        // Migration: add linked_padre_id to matricula_padre if not present
        $padreTable = self::TABLE_SCHOOL_MATRICULA_PADRE;
        $colCheck = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$padreTable'
               AND COLUMN_NAME = 'linked_padre_id'"
        );
        $colRow = Database::fetch_array($colCheck, 'ASSOC');
        if ((int) ($colRow['cnt'] ?? 0) === 0) {
            Database::query("ALTER TABLE $padreTable ADD COLUMN linked_padre_id INT NULL DEFAULT NULL");
        }

        // Migration: add years_duration to plugin_school_academic_level if not present
        $levelTableName = self::TABLE_SCHOOL_ACADEMIC_LEVEL;
        $colCheckLevel = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$levelTableName'
               AND COLUMN_NAME = 'years_duration'"
        );
        $colRowLevel = Database::fetch_array($colCheckLevel, 'ASSOC');
        if ((int) ($colRowLevel['cnt'] ?? 0) === 0) {
            Database::query("ALTER TABLE $levelTableName ADD COLUMN years_duration TINYINT unsigned NOT NULL DEFAULT 1 AFTER order_index");
        }

        // Create refund table
        Database::query("CREATE TABLE IF NOT EXISTS " . self::TABLE_SCHOOL_REFUND . " (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            matricula_id INT unsigned NOT NULL,
            ficha_id INT unsigned NOT NULL,
            user_id INT NULL,
            years_contracted TINYINT unsigned NOT NULL DEFAULT 1,
            years_attended   TINYINT unsigned NOT NULL DEFAULT 0,
            years_remaining  TINYINT unsigned NOT NULL DEFAULT 0,
            admission_paid   DECIMAL(10,2) NOT NULL DEFAULT 0,
            refund_amount    DECIMAL(10,2) NOT NULL DEFAULT 0,
            notes TEXT NULL,
            status ENUM('pending','processed') NOT NULL DEFAULT 'pending',
            processed_date DATE NULL,
            processed_by INT NULL,
            registered_by INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL
        )");

        // Migration: classroom plan table
        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_CLASSROOM_PLAN." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            classroom_id INT unsigned NOT NULL,
            plan_date DATE NOT NULL,
            subject VARCHAR(100) NOT NULL,
            topic TEXT NOT NULL,
            notes TEXT NULL,
            teacher_id INT NOT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NULL,
            INDEX idx_classroom_date (classroom_id, plan_date)
        )");

        // Migration: attendance non-working day calendar
        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ATTENDANCE_NONWORKING." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            type ENUM('holiday','vacation','suspension','free_day') NOT NULL DEFAULT 'holiday',
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            description VARCHAR(255) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL,
            INDEX idx_dates (start_date, end_date)
        )");

        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_CLASSROOM_SCHEDULE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            classroom_id INT unsigned NOT NULL,
            day_of_week TINYINT NOT NULL DEFAULT 0 COMMENT '0=Todos, 1=Lunes, 2=Martes, 3=Miercoles, 4=Jueves, 5=Viernes',
            time_start TIME NOT NULL,
            time_end TIME NOT NULL,
            subject VARCHAR(255) NOT NULL DEFAULT '',
            teacher_id INT NULL,
            teacher_name VARCHAR(255) NULL,
            style VARCHAR(30) NOT NULL DEFAULT '' COMMENT 'empty=normal|break|pause|exit|highlight|fullday',
            sort_order SMALLINT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            INDEX idx_classroom (classroom_id),
            INDEX idx_classroom_day (classroom_id, day_of_week)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        // Migration: add level_id to plugin_school_attendance_schedule if not present
        $schedTableName = self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE;
        $colCheckSched = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$schedTableName'
               AND COLUMN_NAME = 'level_id'"
        );
        $colRowSched = Database::fetch_array($colCheckSched, 'ASSOC');
        if ((int) ($colRowSched['cnt'] ?? 0) === 0) {
            Database::query("ALTER TABLE $schedTableName
                ADD COLUMN level_id INT unsigned NULL DEFAULT NULL AFTER applies_to,
                ADD COLUMN grade_id INT unsigned NULL DEFAULT NULL AFTER level_id");
        }

        // Migration: add exit_time and days (per-weekday shifts) to the schedule table
        $colCheckDays = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$schedTableName'
               AND COLUMN_NAME = 'days'"
        );
        $colRowDays = Database::fetch_array($colCheckDays, 'ASSOC');
        if ((int) ($colRowDays['cnt'] ?? 0) === 0) {
            Database::query("ALTER TABLE $schedTableName
                ADD COLUMN exit_time TIME NULL AFTER late_time,
                ADD COLUMN days VARCHAR(20) NOT NULL DEFAULT '0' AFTER exit_time");
        }

        // Migration: table for user-specific schedule assignments
        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            user_id INT NOT NULL,
            schedule_id INT unsigned NOT NULL,
            created_at DATETIME NOT NULL,
            UNIQUE KEY unique_user_schedule (user_id, schedule_id),
            INDEX idx_schedule (schedule_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        // Migration: allow multiple shifts per user (unique_user -> unique_user_schedule)
        $schedUserTable = self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER;
        $idxCheck = Database::query(
            "SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = '$schedUserTable'
               AND INDEX_NAME = 'unique_user'"
        );
        $idxRow = Database::fetch_array($idxCheck, 'ASSOC');
        if ((int) ($idxRow['cnt'] ?? 0) > 0) {
            Database::query("ALTER TABLE $schedUserTable
                DROP INDEX unique_user,
                ADD UNIQUE KEY unique_user_schedule (user_id, schedule_id)");
        }

        // Support tickets
        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_SUPPORT_TICKET." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            user_id INT NOT NULL,
            subject VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL DEFAULT 'general',
            priority ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
            status ENUM('open','in_progress','resolved','closed') NOT NULL DEFAULT 'open',
            assigned_to INT NULL,
            closed_at DATETIME NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            INDEX idx_user (user_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        Database::query("CREATE TABLE IF NOT EXISTS ".self::TABLE_SCHOOL_SUPPORT_MESSAGE." (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            ticket_id INT unsigned NOT NULL,
            user_id INT NOT NULL,
            body TEXT NOT NULL,
            is_internal TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL,
            INDEX idx_ticket (ticket_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8");

        // Add rewrite rules to .htaccess
        $this->addHtaccessRules();
    }

    public function uninstall()
    {
        $tablesToBeDeleted = [
            self::TABLE_SCHOOL_SUPPORT_ASSIGNEE,
            self::TABLE_SCHOOL_SUPPORT_MESSAGE,
            self::TABLE_SCHOOL_SUPPORT_TICKET,
            self::TABLE_SCHOOL_ATTENDANCE_NONWORKING,
            self::TABLE_SCHOOL_CLASSROOM_PLAN,
            self::TABLE_SCHOOL_REFUND,
            self::TABLE_SCHOOL_MATRICULA_OBSERVACION,
            self::TABLE_SCHOOL_MATRICULA_INFO,
            self::TABLE_SCHOOL_MATRICULA_CONTACTO,
            self::TABLE_SCHOOL_MATRICULA_PADRE,
            self::TABLE_SCHOOL_FICHA_HERMANO,
            self::TABLE_SCHOOL_MATRICULA,
            self::TABLE_SCHOOL_FICHA,
            self::TABLE_SCHOOL_SETTINGS,
            self::TABLE_SCHOOL_ATTENDANCE_LOG,
            self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE,
            self::TABLE_SCHOOL_ATTENDANCE_QR,
            self::TABLE_SCHOOL_EXTRA_PROFILE,
            self::TABLE_SCHOOL_PAYMENT,
            self::TABLE_SCHOOL_PAYMENT_DISCOUNT,
            self::TABLE_SCHOOL_PAYMENT_PERIOD,
            self::TABLE_SCHOOL_PRODUCT_SALE,
            self::TABLE_SCHOOL_PRODUCT,
            self::TABLE_SCHOOL_PRODUCT_CATEGORY,
            self::TABLE_SCHOOL_PAYMENT_PERIOD_PRICE,
            self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_STUDENT,
            self::TABLE_SCHOOL_ACADEMIC_CLASSROOM,
            self::TABLE_SCHOOL_ACADEMIC_GRADE,
            self::TABLE_SCHOOL_ACADEMIC_SECTION,
            self::TABLE_SCHOOL_ACADEMIC_LEVEL,
            self::TABLE_SCHOOL_ACADEMIC_YEAR,
        ];

        foreach ($tablesToBeDeleted as $tableToBeDeleted) {
            $table = Database::get_main_table($tableToBeDeleted);
            $sql = "DROP TABLE IF EXISTS $table";
            Database::query($sql);
        }

        // Remove rewrite rules from .htaccess
        $this->removeHtaccessRules();
    }

    /**
     * Get the rewrite rules for the School plugin.
     */
    private function getHtaccessRules(): string
    {
        return
            "# BEGIN School Plugin\n".
            "RewriteRule ^dashboard$ plugin/school/start.php [L]\n".
            "RewriteRule ^courses$ plugin/school/src/courses/courses.php [L]\n".
            "RewriteRule ^previous$ plugin/school/src/courses/previous.php [L]\n".
            "RewriteRule ^view/course/(\\d{1,})$ plugin/school/src/courses/view.php?session_id=$1 [L]\n".
            "RewriteRule ^home/course/([^/]+)$ plugin/school/src/courses/home.php?cDir=$1 [L]\n".
            "RewriteRule ^attendance$ plugin/school/src/attendance/today.php [L]\n".
            "RewriteRule ^attendance/today$ plugin/school/src/attendance/today.php [L]\n".
            "RewriteRule ^attendance/manual$ plugin/school/src/attendance/manual.php [L]\n".
            "RewriteRule ^attendance/manual_students$ plugin/school/src/attendance/manual_students.php [L,QSA]\n".
            "RewriteRule ^attendance/schedules$ plugin/school/src/attendance/schedules.php [L]\n".
            "RewriteRule ^attendance/reports$ plugin/school/src/attendance/reports.php [L]\n".
            "RewriteRule ^attendance/calendar$ plugin/school/src/attendance/calendar.php [L,QSA]\n".
            "RewriteRule ^attendance/my$ plugin/school/src/attendance/my.php [L]\n".
            "RewriteRule ^attendance/scan$ plugin/school/src/attendance/scan.php [L,QSA]\n".
            "RewriteRule ^attendance/kiosk$ plugin/school/src/attendance/kiosk.php [L]\n".
            "RewriteRule ^profile$ plugin/school/src/profile/profile.php [L]\n".
            "RewriteRule ^avatar$ plugin/school/src/profile/avatar.php [L]\n".
            "RewriteRule ^password$ plugin/school/src/profile/password.php [L]\n".
            "RewriteRule ^extra-profile$ plugin/school/src/profile/extra_profile_data.php [L]\n".
            "RewriteRule ^notifications$ plugin/school/src/notifications/notifications.php [L]\n".
            "RewriteRule ^shopping$ plugin/school/src/shopping/shopping.php [L]\n".
            "RewriteRule ^school-admin$ plugin/school/src/admin/admin.php [L]\n".
            "RewriteRule ^school-admin/settings$ plugin/school/src/admin/settings.php [L]\n".
            "RewriteRule ^admin/reglamento$ plugin/school/src/admin/reglamento.php [L]\n".
            "RewriteRule ^reset/token/([^/]+)$ plugin/school/src/auth/reset.php?token=$1 [L]\n".
            "RewriteRule ^certified$ plugin/school/src/misc/certificates.php [L]\n".
            "RewriteRule ^documents$ plugin/school/src/misc/student_documents.php?%{QUERY_STRING} [L,QSA]\n".
            "RewriteRule ^requests$ plugin/school/src/misc/requests.php [L]\n".
            "RewriteRule ^help$ plugin/school/src/misc/help.php [L]\n".
            "RewriteRule ^payments$ plugin/school/src/payments/payments.php [L]\n".
            "RewriteRule ^payments/students$ plugin/school/src/payments/students.php [L,QSA]\n".
            "RewriteRule ^payments/register$ plugin/school/src/payments/register.php [L,QSA]\n".
            "RewriteRule ^payments/discounts$ plugin/school/src/payments/discounts.php [L,QSA]\n".
            "RewriteRule ^payments/my$ plugin/school/src/payments/my_payments.php [L]\n".
            "RewriteRule ^payments/reports$ plugin/school/src/payments/reports.php [L,QSA]\n".
            "RewriteRule ^payments/receipt$ plugin/school/src/payments/receipt.php [L,QSA]\n".
            "RewriteRule ^payments/pricing$ plugin/school/src/payments/pricing.php [L,QSA]\n".
            "RewriteRule ^products$ plugin/school/src/products/products.php [L]\n".
            "RewriteRule ^products/categories$ plugin/school/src/products/categories.php [L]\n".
            "RewriteRule ^products/sell$ plugin/school/src/products/sell.php [L,QSA]\n".
            "RewriteRule ^products/sales$ plugin/school/src/products/sales.php [L,QSA]\n".
            "RewriteRule ^products/my$ plugin/school/src/products/my_purchases.php [L]\n".
            "RewriteRule ^products/receipt$ plugin/school/src/products/receipt.php [L,QSA]\n".
            "RewriteRule ^academic$ plugin/school/src/academic/index.php [L]\n".
            "RewriteRule ^academic/settings$ plugin/school/src/academic/settings.php [L]\n".
            "RewriteRule ^academic/classroom$ plugin/school/src/academic/classroom.php [L,QSA]\n".
            "RewriteRule ^academic/curricula$ plugin/school/src/academic/curricula.php [L]\n".
            "RewriteRule ^payments/pricing$ plugin/school/src/payments/pricing.php [L,QSA]\n".
            "RewriteRule ^matricula$ plugin/school/src/matricula/list.php [L]\n".
            "RewriteRule ^matricula/nueva$ plugin/school/src/matricula/form.php [L]\n".
            "RewriteRule ^matricula/editar$ plugin/school/src/matricula/form.php [L,QSA]\n".
            "RewriteRule ^matricula/ver$ plugin/school/src/matricula/view.php [L,QSA]\n".
            "RewriteRule ^matricula/alumnos$ plugin/school/src/matricula/alumnos.php [L,QSA]\n".
            "RewriteRule ^payments/refunds$ plugin/school/src/payments/refunds.php [L,QSA]\n".
            "RewriteRule ^payments/refund-receipt$ plugin/school/src/payments/refund_receipt.php [L,QSA]\n".
            "RewriteRule ^my-aula$ plugin/school/src/classroom/my_classroom.php [L,QSA]\n".
            "RewriteRule ^my-aula/mis-alumnos$ plugin/school/src/classroom/mis_alumnos.php [L,QSA]\n".
            "RewriteRule ^my-aula/horario$ plugin/school/src/classroom/schedule.php [L,QSA]\n".
            "RewriteRule ^my-aula/recursos$ plugin/school/src/classroom/distribuir_recursos.php [L,QSA]\n".
            "RewriteRule ^support$ plugin/school/src/support/list.php [L]\n".
            "RewriteRule ^support/view$ plugin/school/src/support/view.php [L,QSA]\n".
            "RewriteRule ^support/settings$ plugin/school/src/support/settings.php [L]\n".
            "RewriteRule ^course/quizzes$ plugin/school/src/courses/quizzes.php [L,QSA]\n".
            "RewriteRule ^course/quiz$ plugin/school/src/courses/quiz_overview.php [L,QSA]\n".
            "# END School Plugin";
    }

    /**
     * Add School plugin rewrite rules to .htaccess.
     */
    private function addHtaccessRules(): bool
    {
        $htaccessPath = api_get_path(SYS_PATH).'.htaccess';

        if (!file_exists($htaccessPath) || !is_writable($htaccessPath)) {
            return false;
        }

        $content = file_get_contents($htaccessPath);

        // Already added
        if (strpos($content, '# BEGIN School Plugin') !== false) {
            return true;
        }

        $rules = $this->getHtaccessRules();

        // Insert after the certificates rewrite rule block
        $marker = "RewriteRule ^certificates/$ certificates/index.php?id=%1 [L]\n";
        $pos = strpos($content, $marker);

        if ($pos !== false) {
            $insertPos = $pos + strlen($marker);
            $content = substr($content, 0, $insertPos)."\n".$rules."\n".substr($content, $insertPos);
        } else {
            // Fallback: insert after RewriteEngine on
            $marker2 = "RewriteEngine on\n";
            $pos2 = strpos($content, $marker2);
            if ($pos2 !== false) {
                $insertPos = $pos2 + strlen($marker2);
                $content = substr($content, 0, $insertPos)."\n".$rules."\n".substr($content, $insertPos);
            } else {
                return false;
            }
        }

        return file_put_contents($htaccessPath, $content) !== false;
    }

    /**
     * Remove School plugin rewrite rules from .htaccess.
     */
    private function removeHtaccessRules(): bool
    {
        $htaccessPath = api_get_path(SYS_PATH).'.htaccess';

        if (!file_exists($htaccessPath) || !is_writable($htaccessPath)) {
            return false;
        }

        $content = file_get_contents($htaccessPath);

        // Remove the block between markers including surrounding blank lines
        $pattern = '/\n?# BEGIN School Plugin\n.*?# END School Plugin\n?/s';
        $content = preg_replace($pattern, "\n", $content);

        return file_put_contents($htaccessPath, $content) !== false;
    }

    /**
     * Get a setting from the plugin_school_settings table.
     */
    public function getSchoolSetting(string $variable): ?string
    {
        $table = self::TABLE_SCHOOL_SETTINGS;
        $variable = Database::escape_string($variable);
        $sql = "SELECT value FROM $table WHERE variable = '$variable' LIMIT 1";
        $result = Database::query($sql);
        if ($row = Database::fetch_assoc($result)) {
            return $row['value'];
        }
        return null;
    }

    /**
     * Save or update a setting in the plugin_school_settings table.
     */
    public function setSchoolSetting(string $variable, ?string $value): void
    {
        $table = self::TABLE_SCHOOL_SETTINGS;
        $variable = Database::escape_string($variable);
        $value = Database::escape_string($value ?? '');
        $sql = "INSERT INTO $table (variable, value) VALUES ('$variable', '$value')
                ON DUPLICATE KEY UPDATE value = '$value'";
        Database::query($sql);
    }

    /**
     * Get the custom logo URL, or null if not set.
     */
    public function getCustomLogo(): ?string
    {
        $logo = $this->getSchoolSetting('custom_logo');
        if (!empty($logo)) {
            $fullPath = api_get_path(SYS_UPLOAD_PATH).'plugins/school/'.$logo;
            if (file_exists($fullPath)) {
                return api_get_path(WEB_UPLOAD_PATH).'plugins/school/'.$logo;
            }
        }
        return null;
    }

    /**
     * @param string $variable
     * @param mixed  $value
     */
    public function assign(string $variable, $value = '')
    {
        $this->params[$variable] = $value;
    }

    public function fetch(string $template): string
    {
        $template = $this->twig->loadTemplate($template);
        return $template->render($this->params);
    }

    /**
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function display($template)
    {
        echo $this->twig->render($template, $this->params);
    }

    /**
     * Call non-static for self::findTemplateFilePath.
     *
     * @see self::findTemplateFilePath()
     *
     * @param string $name
     *
     * @return string
     */
    public function get_template($name): string
    {
        return self::find_template($name);
    }
    /**
     * @throws Exception
     */
    public function find_template($name): string
    {
        return self::findTemplateFilePath($name);
    }

    /**
     * Returns the sub-folder and filename for the given tpl file.
     * @param string $name
     *
     * @return string
     */
    public static function findTemplateFilePath($name)
    {
        if (empty($name)) {
            throw new Exception('Template name cannot be empty');
        }

        $sysTemplatePath = api_get_path(SYS_PLUGIN_PATH);
        $filePath = $sysTemplatePath . "school/view/$name";

        if (file_exists($filePath)) {
            return $filePath;
        } else {
            throw new Exception("Template file not found: $filePath");
        }
    }

    public function getBreadCrumb(): string
    {
        global $interbreadcrumb, $language_file;
        $nameTools = $this->title;
        $breadcrumb = return_breadcrumb(
            $interbreadcrumb,
            $language_file,
            $nameTools
        );

        return $breadcrumb;
    }
    /**
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     */
    public function display_blank_template()
    {

        $tpl = $this->twig->loadTemplate('layout/blank.tpl');
        $this->display($tpl);
    }

    public function display_none_template()
    {

        $tpl = $this->twig->loadTemplate('layout/none.tpl');
        $this->display($tpl);
    }

    public function display_login_template()
    {
        $tpl = $this->twig->loadTemplate('layout/login.tpl');
        $this->display($tpl);
    }

    public function setSidebar($section = '')
    {
        $institution = api_get_setting('Institution');
        $theme = api_get_visual_theme();
        $themeDir = Template::getThemeDir($theme);
        $logoPath = api_get_path(WEB_CSS_PATH).$themeDir."images/header-logo-vector.svg";
        $siteName = api_get_setting('siteName');
        $imageAttributes = [
            'title' => $siteName,
            'class' => 'logo-site',
            'id' => 'header-logo',
        ];

        // Use custom logo if set
        $customLogo = $this->getCustomLogo();
        if ($customLogo) {
            $logoPath = $customLogo;
        }

        $enabledSearch = false;
        if($this->get('activate_search') == 'true'){
            $enabledSearch = true;
        }

        $logoPathImg = Display::img($logoPath, $institution, $imageAttributes);

        $this->assign('logo', $logoPathImg);
        $this->assign('logo_svg', $customLogo ? $logoPathImg : self::display_logo());
        $this->assign('logo_icon', $customLogo ? $logoPathImg : self::display_logo_icon());

        // Sidebar icon for collapsed state
        $sidebarIcon = $this->getSchoolSetting('sidebar_icon');
        if ($sidebarIcon) {
            $sidebarIconUrl = api_get_path(WEB_UPLOAD_PATH).'plugins/school/'.$sidebarIcon;
            $this->assign('sidebar_icon_url', $sidebarIconUrl);
        } else {
            $this->assign('sidebar_icon_url', '');
        }

        $this->assign('enabled_search', $enabledSearch);

        $menus = self::getMenus($section);
        $this->assign('menus', $menus);

        $currentSectionLabel = '';
        foreach ($menus as $menu) {
            if (!empty($menu['class']) && $menu['class'] === 'active') {
                $currentSectionLabel = $menu['label'];
                break;
            }
        }
        $this->assign('current_section_label', $currentSectionLabel);
        $this->assign('platform_name', api_get_setting('siteName'));
        $this->assign('institution_name', api_get_setting('Institution'));

        // Custom logo dimensions from admin settings
        $this->assign('custom_logo_width', $this->getSchoolSetting('logo_width') ?? '');
        $this->assign('custom_logo_height', $this->getSchoolSetting('logo_height') ?? '');

        // Custom colors from admin settings
        $this->assign('custom_primary_color', $this->getSchoolSetting('primary_color') ?? '');
        $this->assign('custom_sidebar_brand_color', $this->getSchoolSetting('sidebar_brand_color') ?? '');
        $this->assign('custom_sidebar_color', $this->getSchoolSetting('sidebar_color') ?? '');
        $this->assign('custom_sidebar_item_active_text', $this->getSchoolSetting('sidebar_item_active_text') ?? '');
        $this->assign('custom_sidebar_text_color', $this->getSchoolSetting('sidebar_text_color') ?? '');

        $content = $this->fetch('/layout/sidebar.tpl');
        $this->assign('sidebar', $content);

        // Soporte flotante para usuarios no-admin
        $toolEnabled = $this->get('tool_enable') == 'true';
        $isAdmin     = api_is_platform_admin();
        if ($toolEnabled && !$isAdmin) {
            $defaultCats = '[{"name":"General","active":true},{"name":"Acceso / Contraseña","active":true},{"name":"Pagos","active":true},{"name":"Cursos","active":true},{"name":"Otro","active":true}]';
            $allCats     = json_decode($this->getSchoolSetting('support_categories') ?: $defaultCats, true) ?: [];
            $activeCats  = array_values(array_filter($allCats, function($c) { return !empty($c['active']); }));
            $this->assign('support_show_button',      true);
            $this->assign('support_attention_message', $this->getSchoolSetting('support_attention_message') ?: '');
            $this->assign('support_whatsapp',          $this->getSchoolSetting('support_whatsapp') ?: '');
            $this->assign('support_categories',        $activeCats);
            $this->assign('support_ajax_url',          api_get_path(WEB_PLUGIN_PATH) . 'school/ajax/ajax_support.php');
        } else {
            $this->assign('support_show_button', false);
        }
    }

    public function setNavBar()
    {
        $this->assign('show_alerts_dropdown', $this->get('show_alerts_dropdown') !== 'false');
        $this->assign('show_back_to_portal', $this->get('show_back_to_portal') !== 'false');

        if (api_is_platform_admin() && $this->get('tool_enable') == 'true') {
            require_once __DIR__ . '/src/SupportManager.php';
            $this->assign('support_open_count', SupportManager::getUnreadCountForAdmin());
        } else {
            $this->assign('support_open_count', 0);
        }

        $content = $this->fetch('/layout/navbar.tpl');
        $this->assign('navbar', $content);
    }

    public function getSessionsByCategoryCount($userID, $history = false): int
    {
        $accessUrlId = api_get_current_access_url_id();
        $table_session = Database::get_main_table(TABLE_MAIN_SESSION);
        $table_session_category = Database::get_main_table(TABLE_MAIN_SESSION_CATEGORY);
        $table_session_user = Database::get_main_table(TABLE_MAIN_SESSION_USER);
        $table_session_course_user = Database::get_main_table(TABLE_MAIN_SESSION_COURSE_USER);
        $table_access_url_session = Database::get_main_table(TABLE_MAIN_ACCESS_URL_REL_SESSION);

        $sql = "
            SELECT COUNT(*) AS total_courses FROM (
                SELECT DISTINCT s.id
                FROM $table_session s
                INNER JOIN $table_session_user srs ON srs.session_id = s.id
                INNER JOIN $table_access_url_session aus ON aus.session_id = s.id
                WHERE srs.user_id = $userID AND aus.access_url_id = $accessUrlId
                UNION
                SELECT DISTINCT s.id
                FROM $table_session s
                INNER JOIN $table_session_course_user scru ON scru.session_id = s.id
                INNER JOIN $table_access_url_session aus ON aus.session_id = s.id
                WHERE scru.user_id = $userID AND scru.status = 2 AND aus.access_url_id = $accessUrlId
                UNION
                SELECT DISTINCT s.id
                FROM $table_session s
                INNER JOIN $table_access_url_session aus ON aus.session_id = s.id
                WHERE s.id_coach = $userID AND aus.access_url_id = $accessUrlId
            ) AS user_sessions ";
        $result = Database::query($sql);

        if (empty($result)) {
            return 0;
        }
        $total = 0;
        if (Database::num_rows($result) > 0) {
            foreach ($result as $row) {
                $total = $row['total_courses'];
            }
        }
        return $total;

    }
    public function saveRequest($values): int
    {
        if (!is_array($values)) {
            return 0;
        }
        $table_request = Database::get_main_table(self::TABLE_SCHOOL_REQUEST);
        $params = [
            'title' => $values['title'],
            'board_id' => $values['board_id'],
            'phase_id' => $values['phase_id'],
            'description' => $values['description'],
            'session_id' => $values['session_id'],
            'start_time' => date('Y-m-d H:i:s'),
            'end_time' => $values['end_time'] ?? NULL,
            'user_id' => api_get_user_id(),
            'activate' => $values['activate'] ?? 1
        ];
        return Database::insert($table_request, $params);
    }
    public function getRequestUser($userID): array
    {
        $list = [];
        $table_request = self::TABLE_SCHOOL_REQUEST;
        $sql = "SELECT * FROM $table_request psr WHERE psr.user_id = $userID ";
        $result = Database::query($sql);
        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                $list[] = [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'board_id' => $row['board_id'],
                    'phase_id' => $row['phase_id'],
                    'description' => $row['description'],
                    'session_id' => $row['session_id'],
                    'start_time' => $row['start_time'],
                    'end_time' => $row['end_time'],
                    'user_id' => $row['user_id'],
                    'activate' => $row['activate']
                ];
            }
        }
        return $list;
    }

    public function getSessionRelUser($userID): array
    {
        $table_session_user = Database::get_main_table(TABLE_MAIN_SESSION_USER);
        $table_session = Database::get_main_table(TABLE_MAIN_SESSION);

        $sql = "SELECT
                    sru.session_id,
                    s.name
                FROM $table_session_user sru
                INNER JOIN $table_session s
                ON s.id = sru.session_id
                WHERE sru.user_id = $userID;";

        $result = Database::query($sql);
        $list = [];
        if (Database::num_rows($result) > 0) {
            foreach ($result as $row) {
                $list[$row['session_id']] = $row['name'];
            }
        }
        return $list;
    }
    public function getSessionsByCategory($userID, $history = false, $alls = false): array
    {
        $total = 0;
        $categories = [];
        $accessUrlId = api_get_current_access_url_id();
        $table_session = Database::get_main_table(TABLE_MAIN_SESSION);
        $table_session_category = Database::get_main_table(TABLE_MAIN_SESSION_CATEGORY);
        $table_session_user = Database::get_main_table(TABLE_MAIN_SESSION_USER);
        $table_session_course_user = Database::get_main_table(TABLE_MAIN_SESSION_COURSE_USER);
        $table_access_url_session = Database::get_main_table(TABLE_MAIN_ACCESS_URL_REL_SESSION);
        $sql = "
            SELECT
                s.id,
                s.id_coach,
                s.session_category_id AS 'id_category',
                sc.name AS 'category',
                s.name,
                s.description,
                s.nbr_courses,
                s.nbr_users,
                s.display_start_date,
                s.display_end_date,
                s.access_start_date,
                s.access_end_date,
                COALESCE(DATE(srs.registered_at), CURDATE()) AS 'registered_at',
                CASE
                    WHEN s.id_coach = $userID THEN 'true'
                    WHEN srs.user_id = $userID AND srs.relation_type = 1 THEN 'true'
                    ELSE 'false'
                END AS coach
            FROM $table_session s
            LEFT JOIN $table_session_user srs ON srs.session_id = s.id AND srs.user_id = $userID
            LEFT JOIN $table_session_course_user scru ON scru.session_id = s.id AND scru.user_id = $userID AND scru.status = 2
            LEFT JOIN $table_session_category sc ON sc.id = s.session_category_id
            INNER JOIN $table_access_url_session aus ON aus.session_id = s.id
            WHERE (srs.user_id = $userID OR scru.user_id = $userID OR s.id_coach = $userID) AND aus.access_url_id = $accessUrlId
            GROUP BY s.id ";

        $result = Database::query($sql);

        if (empty($result)) {
            return [];
        }

        // Aquí obtenemos todos los resultados primero
        $rows = $result->fetchAll(PDO::FETCH_ASSOC);
        $isAdmin = api_is_platform_admin();

        if (count($rows) > 0) {

            usort($rows, function($a, $b) {
                return strtotime($b['display_start_date']) <=> strtotime($a['display_start_date']);
            });

            $total = count($rows);
            foreach ($rows as $row) {
                $endDateSession = api_get_local_time($row['display_end_date']);
                $courseList = self::getCoursesListBySession($userID, $row['id']);
                $shortDate = $this->formatDateToSpanish($endDateSession);
                $dateRegister = api_format_date($row['registered_at'], DATE_FORMAT_SHORT);
                $row['registered_at'] = $dateRegister;
                $row['short_date'] = $shortDate;
                $row['number_courses'] = count($courseList);
                $row['courses'] = $courseList;
                $row['session_image'] = self::get_svg_icon('course', $row['name'], 32);
                $row['session_image_mobile'] = self::get_svg_icon('course', $row['name'], 22, true);
                $row['certificate_url'] = api_get_path(WEB_PLUGIN_PATH) . 'school/src/certificate_regular.php?id_session=' . $row['id'];
                $row['meet_url'] = $this->getSessionMeetUrl((int) $row['id']);
                $row['board_url'] = $this->getSessionBoardUrl((int) $row['id']);
                $row['is_board_teacher'] = $this->isSessionTeacher((int) $userID, (int) $row['id']);
                $row['board_go_url'] = $this->getSessionBoardGoUrl((int) $row['id']);
                // Los docentes ven siempre el botón (si no hay pizarra, se crea al hacer clic)
                $row['can_open_board'] = $row['board_url'] !== '' || ($row['is_board_teacher'] && $this->isBoardSsoEnabled());
                $row['can_edit_board'] = $isAdmin || $row['is_board_teacher'];
                $row['board_always_visible'] = $row['is_board_teacher'] && $this->isBoardSsoEnabled();
                $row['can_edit_meet'] = $isAdmin;
                if (is_null($row['id_category'])) {
                    $row['id_category'] = 4;
                    $row['category'] = self::get_lang('OnlineCourses');
                }
                if (!isset($categories[$row['id_category']])) {
                    $nameImage = 'category_' . $row['id_category'];
                    $categories[$row['id_category']] = [
                        'category_id' => $row['id_category'],
                        'category_name' => $row['category'],
                        'category_image' => self::get_svg_icon($nameImage, $row['category'], 50),
                        'sessions' => []
                    ];
                }
                $categories[$row['id_category']]['sessions'][] = $row;
            }
        }

        return [
            'total' => $total,
            'categories' => $categories
        ];

    }

    // ==================== GOOGLE MEET POR SESIÓN ====================

    const SESSION_MEET_FIELD = 'google_meet_url';

    /**
     * Crea (si no existe) el campo extra de sesión donde se guarda el enlace de Google Meet.
     */
    public function ensureSessionMeetField(): int
    {
        $extraField = new ExtraField('session');

        return (int) $extraField->save([
            'variable' => self::SESSION_MEET_FIELD,
            'display_text' => 'Enlace de Google Meet',
            'field_type' => ExtraField::FIELD_TYPE_TEXT,
            'visible_to_self' => 1,
            'visible_to_others' => 1,
            'changeable' => 1,
            'filter' => 0,
        ]);
    }

    /**
     * Devuelve el enlace de Google Meet de una sesión ('' si no tiene).
     */
    public function getSessionMeetUrl(int $sessionId): string
    {
        if ($sessionId <= 0) {
            return '';
        }
        $fieldValue = new ExtraFieldValue('session');
        $value = $fieldValue->get_values_by_handler_and_field_variable($sessionId, self::SESSION_MEET_FIELD);

        return !empty($value['value']) ? (string) $value['value'] : '';
    }

    /**
     * Normaliza y valida un enlace de Google Meet.
     * Devuelve la URL normalizada, '' si viene vacía, o null si no es válida.
     */
    public function normalizeMeetUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        $parts = parse_url($url);
        if (empty($parts['host']) || strtolower($parts['host']) !== 'meet.google.com') {
            return null;
        }
        $path = $parts['path'] ?? '';
        if ($path === '' || $path === '/') {
            return null;
        }
        $normalized = 'https://meet.google.com' . $path;
        if (!empty($parts['query'])) {
            $normalized .= '?' . $parts['query'];
        }

        return $normalized;
    }

    /**
     * Sesiones con enlace de Google Meet y/o pizarra digital que debe ver el usuario en su dashboard:
     * las sesiones en las que está inscrito (alumno, docente de curso o coach), más,
     * para docentes, las sesiones de las aulas del año activo donde es tutor o auxiliar.
     *
     * @param array $categories Resultado de getSessionsByCategory()['categories']
     */
    public function getMeetSessionsForUser(int $userId, array $categories): array
    {
        $meetSessions = [];
        foreach ($categories as $category) {
            foreach ($category['sessions'] as $session) {
                if (!empty($session['meet_url']) || !empty($session['can_open_board'])) {
                    $meetSessions[(int) $session['id']] = [
                        'id' => (int) $session['id'],
                        'name' => $session['name'],
                        'meet_url' => $session['meet_url'] ?? '',
                        'board_url' => $session['board_url'] ?? '',
                        'board_go_url' => $this->getSessionBoardGoUrl((int) $session['id']),
                        'can_open_board' => !empty($session['can_open_board']),
                    ];
                }
            }
        }

        if ($userId > 0) {
            $cTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM);
            $auxTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_AUXILIARY);
            $yTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
            $sTable = Database::get_main_table(TABLE_MAIN_SESSION);
            $sql = "SELECT DISTINCT s.id, s.name
                    FROM $cTable c
                    INNER JOIN $yTable y ON y.id = c.academic_year_id AND y.active = 1
                    INNER JOIN $sTable s ON s.id = c.session_id
                    LEFT JOIN $auxTable a ON a.classroom_id = c.id AND a.user_id = $userId
                    WHERE c.tutor_id = $userId OR a.user_id IS NOT NULL";
            $result = Database::query($sql);
            while ($row = Database::fetch_array($result, 'ASSOC')) {
                $sessionId = (int) $row['id'];
                if (isset($meetSessions[$sessionId])) {
                    continue;
                }
                $meetUrl = $this->getSessionMeetUrl($sessionId);
                $boardUrl = $this->getSessionBoardUrl($sessionId);
                // Tutor o auxiliar del aula: puede crear la pizarra aunque aún no exista
                $canOpenBoard = $boardUrl !== '' || $this->isBoardSsoEnabled();
                if ($meetUrl !== '' || $canOpenBoard) {
                    $meetSessions[$sessionId] = [
                        'id' => $sessionId,
                        'name' => $row['name'],
                        'meet_url' => $meetUrl,
                        'board_url' => $boardUrl,
                        'board_go_url' => $this->getSessionBoardGoUrl($sessionId),
                        'can_open_board' => $canOpenBoard,
                    ];
                }
            }
        }

        return array_values($meetSessions);
    }

    /**
     * Solo los administradores de la plataforma pueden configurar el enlace de Meet.
     */
    public function canManageSessionMeet(): bool
    {
        return api_is_platform_admin();
    }

    /**
     * Guarda (o borra, si $url es '') el enlace de Google Meet de una sesión.
     */
    public function saveSessionMeetUrl(int $sessionId, string $url): bool
    {
        $fieldId = $this->ensureSessionMeetField();
        if (!$fieldId) {
            return false;
        }
        $fieldValue = new ExtraFieldValue('session');
        $fieldValue->save([
            'field_id' => $fieldId,
            'item_id' => $sessionId,
            'value' => $url,
        ]);

        return true;
    }

    // ==================== PIZARRA DIGITAL (TIZAIA) POR SESIÓN ====================

    const SESSION_BOARD_FIELD = 'tizaia_board_url';

    /**
     * Crea (si no existe) el campo extra de sesión donde se guarda el enlace de la pizarra digital de tizaia.app.
     */
    public function ensureSessionBoardField(): int
    {
        $extraField = new ExtraField('session');

        return (int) $extraField->save([
            'variable' => self::SESSION_BOARD_FIELD,
            'display_text' => 'Enlace de la pizarra digital (Tizaia)',
            'field_type' => ExtraField::FIELD_TYPE_TEXT,
            'visible_to_self' => 1,
            'visible_to_others' => 1,
            'changeable' => 1,
            'filter' => 0,
        ]);
    }

    /**
     * Devuelve el enlace de la pizarra digital de una sesión ('' si no tiene).
     */
    public function getSessionBoardUrl(int $sessionId): string
    {
        if ($sessionId <= 0) {
            return '';
        }
        $fieldValue = new ExtraFieldValue('session');
        $value = $fieldValue->get_values_by_handler_and_field_variable($sessionId, self::SESSION_BOARD_FIELD);

        return !empty($value['value']) ? (string) $value['value'] : '';
    }

    /**
     * Normaliza y valida un enlace de pizarra de tizaia.app (o un subdominio).
     * Devuelve la URL normalizada (https), '' si viene vacía, o null si no es válida.
     */
    public function normalizeBoardUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        $parts = parse_url($url);
        if (empty($parts['host'])) {
            return null;
        }
        $host = strtolower($parts['host']);
        $configuredHost = strtolower((string) parse_url($this->getTizaiaBaseUrl(), PHP_URL_HOST));
        if ($host !== 'tizaia.app' && substr($host, -strlen('.tizaia.app')) !== '.tizaia.app' && $host !== $configuredHost) {
            return null;
        }
        $path = $parts['path'] ?? '';
        if (($path === '' || $path === '/') && empty($parts['query']) && empty($parts['fragment'])) {
            return null;
        }
        $port = !empty($parts['port']) ? ':' . (int) $parts['port'] : '';
        // Una instalación local (sin HTTPS) conserva su esquema
        $scheme = ($host === $configuredHost && stripos($this->getTizaiaBaseUrl(), 'http://') === 0) ? 'http' : 'https';
        $normalized = $scheme . '://' . $host . $port . ($path === '' ? '/' : $path);
        if (!empty($parts['query'])) {
            $normalized .= '?' . $parts['query'];
        }
        if (!empty($parts['fragment'])) {
            $normalized .= '#' . $parts['fragment'];
        }

        return $normalized;
    }

    /**
     * Guarda (o borra, si $url es '') el enlace de la pizarra digital de una sesión.
     */
    public function saveSessionBoardUrl(int $sessionId, string $url): bool
    {
        $fieldId = $this->ensureSessionBoardField();
        if (!$fieldId) {
            return false;
        }
        $fieldValue = new ExtraFieldValue('session');
        $fieldValue->save([
            'field_id' => $fieldId,
            'item_id' => $sessionId,
            'value' => $url,
        ]);

        return true;
    }

    /**
     * Dirección de Tizaia (sin barra final).
     */
    public function getTizaiaBaseUrl(): string
    {
        $url = trim((string) $this->get('tizaia_url'));

        return rtrim($url !== '' ? $url : 'https://tizaia.app', '/');
    }

    /**
     * Si está configurada la clave compartida con Tizaia (ingreso sin volver a iniciar sesión).
     */
    public function isBoardSsoEnabled(): bool
    {
        // Tizaia (HS256) solo acepta claves de 32 caracteres o más
        return strlen(trim((string) $this->get('tizaia_sso_secret'))) >= 32;
    }

    /**
     * Código de la pizarra (ULID) de un enlace https://tizaia.app/pizarras/{codigo}; '' si no lo es.
     */
    public function getBoardCodeFromUrl(string $url): string
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        if (preg_match('#/pizarras/([0-9A-HJKMNP-TV-Za-hjkmnp-tv-z]{26})/?$#', $path, $m)) {
            return strtolower($m[1]);
        }

        return '';
    }

    /**
     * Nuevo código de pizarra (ULID en minúsculas, como los genera Tizaia).
     */
    public function generateBoardCode(): string
    {
        $alphabet = '0123456789abcdefghjkmnpqrstvwxyz';
        $time = (int) floor(microtime(true) * 1000);
        $code = '';
        for ($i = 0; $i < 10; $i++) {
            $code = $alphabet[$time % 32] . $code;
            $time = intdiv($time, 32);
        }
        for ($i = 0; $i < 16; $i++) {
            $code .= $alphabet[random_int(0, 31)];
        }

        return $code;
    }

    /**
     * Si el usuario enseña en la sesión: coach general, docente (coach) de un curso de la sesión,
     * o tutor/auxiliar de un aula vinculada a la sesión.
     */
    public function isSessionTeacher(int $userId, int $sessionId): bool
    {
        if ($userId <= 0 || $sessionId <= 0) {
            return false;
        }

        $sessionTable = Database::get_main_table(TABLE_MAIN_SESSION);
        $sessionCourseUserTable = Database::get_main_table(TABLE_MAIN_SESSION_COURSE_USER);
        $classroomTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM);
        $auxTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_AUXILIARY);

        $sql = "SELECT 1 FROM $sessionTable WHERE id = $sessionId AND id_coach = $userId
                UNION
                SELECT 1 FROM $sessionCourseUserTable WHERE session_id = $sessionId AND user_id = $userId AND status = 2
                UNION
                SELECT 1 FROM $classroomTable c
                    LEFT JOIN $auxTable a ON a.classroom_id = c.id AND a.user_id = $userId
                    WHERE c.session_id = $sessionId AND (c.tutor_id = $userId OR a.user_id IS NOT NULL)
                LIMIT 1";

        return Database::num_rows(Database::query($sql)) > 0;
    }

    /**
     * Si el usuario puede configurar el enlace de la pizarra de la sesión: administradores y docentes de la sesión.
     */
    public function canManageSessionBoard(int $sessionId, ?int $userId = null): bool
    {
        return api_is_platform_admin()
            || $this->isSessionTeacher($userId ?? (int) api_get_user_id(), $sessionId);
    }

    /**
     * Enlace que abre la pizarra de la sesión pasando por board_go.php (ingreso sin volver a iniciar sesión).
     */
    public function getSessionBoardGoUrl(int $sessionId): string
    {
        return api_get_path(WEB_PLUGIN_PATH) . 'school/src/courses/board_go.php?session_id=' . $sessionId;
    }

    /**
     * URL de ingreso a Tizaia con un token firmado (HS256, 2 minutos, de un solo uso) que identifica al usuario.
     *
     * @param array $userInfo   Resultado de api_get_user_info()
     * @param bool  $isTeacher  Docente de la sesión: puede crear la pizarra y vincularla al aula
     */
    public function buildBoardSsoUrl(array $userInfo, string $boardCode, bool $isTeacher, string $title): string
    {
        $now = time();
        $studentRole = $this->get('tizaia_student_role') === 'editor' ? 'editor' : 'lector';
        $payload = [
            'iss' => 'chamilo',
            'aud' => 'tizaia',
            'iat' => $now,
            'exp' => $now + 120,
            'jti' => bin2hex(random_bytes(16)),
            'email' => (string) ($userInfo['email'] ?? ''),
            'nombres' => (string) ($userInfo['firstname'] ?? ''),
            'apellidos' => (string) ($userInfo['lastname'] ?? ''),
            'tipo' => ($isTeacher || (int) ($userInfo['status'] ?? 0) === COURSEMANAGER) ? 'docente' : 'estudiante',
            'pizarra' => $boardCode,
            'rol' => ($isTeacher || api_is_platform_admin()) ? 'editor' : $studentRole,
            'docente' => $isTeacher,
            'titulo' => $title,
        ];
        $token = \Firebase\JWT\JWT::encode($payload, trim((string) $this->get('tizaia_sso_secret')), 'HS256');

        return $this->getTizaiaBaseUrl() . '/aula-virtual?token=' . urlencode($token);
    }

    public function getBaseCoursesByUser($userID): array
    {
        $courseList = CourseManager::get_courses_list_by_user_id($userID, false);

        // Order descending by id (most recent first)
        usort($courseList, function($a, $b) {
            return $b['real_id'] <=> $a['real_id'];
        });

        $courses = [];
        $count = 0;

        foreach ($courseList as $course) {
            $count++;
            $courseId = $course['real_id'];
            $courseCode = $course['code'];
            $courseTitle = $course['title'];

            $ribbon = ($count % 2 == 0) ? 'even' : 'odd';

            $coursePicSys = api_get_path(SYS_COURSE_PATH) . $courseCode . '/course-pic.png';
            $courses[] = [
                'id' => $courseId,
                'code' => $courseCode,
                'title' => $courseTitle,
                'icon' => self::get_svg_icon('course', $courseTitle, 32),
                'icon_mobile' => self::get_svg_icon('course', $courseTitle, 22, true),
                'url' => api_get_path(WEB_PATH).'home/course/'.$courseCode,
                'ribbon' => $ribbon,
                'image_url' => file_exists($coursePicSys)
                    ? api_get_path(WEB_COURSE_PATH) . $courseCode . '/course-pic.png'
                    : '',
            ];
        }

        return [
            'total' => count($courses),
            'courses' => $courses,
        ];
    }

    function generateBarcode($code): string
    {
        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($code, $generator::TYPE_CODE_128);
        return base64_encode($barcode);
    }
    public function formatDateToSpanish($date)
    {
        $months = array(
            'Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun',
            'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'
        );

        $shortDate = date('d M Y', strtotime($date));
        $month = date('M', strtotime($date));
        return str_replace($month, $months[$month], $shortDate);
    }

    public function getCoursesListBySession($user_id, $session_id): array
    {
        // Database Table Definitions
        $tbl_session = Database::get_main_table(TABLE_MAIN_SESSION);
        $tableCourse = Database::get_main_table(TABLE_MAIN_COURSE);
        $tbl_session_course_user = Database::get_main_table(TABLE_MAIN_SESSION_COURSE_USER);
        $tbl_session_course = Database::get_main_table(TABLE_MAIN_SESSION_COURSE);
        $tbl_session_user = Database::get_main_table(TABLE_MAIN_SESSION_USER);
        $tbl_user = Database::get_main_table(TABLE_MAIN_USER);

        $user_id = (int) $user_id;
        $session_id = (int) $session_id;
        // We filter the courses from the URL
        $join_access_url = $where_access_url = '';
        if (api_get_multiple_access_url()) {
            $urlId = api_get_current_access_url_id();
            if ($urlId != -1) {
                $tbl_url_session = Database::get_main_table(TABLE_MAIN_ACCESS_URL_REL_SESSION);
                $join_access_url = " ,  $tbl_url_session url_rel_session ";
                $where_access_url = " AND access_url_id = $urlId AND url_rel_session.session_id = $session_id ";
            }
        }

        $sql = "SELECT DISTINCT
                    c.title,
                    c.id as real_id,
                    c.code as course_code,
                    sc.id as insertion_order,
                    sc.position,
                    c.unsubscribe,
                    (
                        SELECT CONCAT(u.firstname, ' ', u.lastname)
                        FROM $tbl_session_course_user scu_coach
                        INNER JOIN $tbl_user u ON u.id = scu_coach.user_id
                        WHERE scu_coach.session_id = sc.session_id
                        AND scu_coach.c_id = sc.c_id
                        AND scu_coach.status = 2
                        LIMIT 1
                    ) AS course_coach_name,
                    (
                        SELECT scu_cid.user_id
                        FROM $tbl_session_course_user scu_cid
                        WHERE scu_cid.session_id = sc.session_id
                        AND scu_cid.c_id = sc.c_id
                        AND scu_cid.status = 2
                        LIMIT 1
                    ) AS course_coach_user_id
                FROM $tbl_session_course sc
                INNER JOIN $tableCourse as c ON (sc.c_id = c.id)
                $join_access_url
                WHERE sc.session_id = $session_id
                AND (
                    EXISTS (
                        SELECT 1 FROM $tbl_session_course_user scu
                        WHERE scu.session_id = sc.session_id
                        AND scu.c_id = sc.c_id
                        AND scu.user_id = $user_id
                        AND scu.status IN (0, 2)
                    )
                    OR EXISTS (
                        SELECT 1 FROM $tbl_session_user sru
                        WHERE sru.session_id = sc.session_id
                        AND sru.user_id = $user_id
                        AND sru.relation_type = 1
                    )
                    OR EXISTS (
                        SELECT 1 FROM $tbl_session s
                        WHERE s.id = sc.session_id
                        AND s.id_coach = $user_id
                    )
                )
                $where_access_url ORDER BY sc.position ASC ";

        $myCourseList = [];
        $courses = [];

        $result = Database::query($sql);
        $rows = $result->fetchAll(PDO::FETCH_ASSOC);

        // Build map of all coaches per course for this session
        $coachesMap = [];
        if (!empty($rows)) {
            $courseIds = array_unique(array_column($rows, 'real_id'));
            $courseIdsStr = implode(',', array_map('intval', $courseIds));
            $sqlCoaches = "SELECT scu.c_id, scu.user_id, CONCAT(u.firstname, ' ', u.lastname) AS coach_name
                           FROM $tbl_session_course_user scu
                           INNER JOIN $tbl_user u ON u.id = scu.user_id
                           WHERE scu.session_id = $session_id
                             AND scu.c_id IN ($courseIdsStr)
                             AND scu.status = 2
                           ORDER BY u.lastname ASC, u.firstname ASC";
            $coachResult = Database::query($sqlCoaches);
            while ($coachRow = Database::fetch_array($coachResult, 'ASSOC')) {
                $coachesMap[(int)$coachRow['c_id']][] = [
                    'id'   => (int)$coachRow['user_id'],
                    'name' => $coachRow['coach_name'],
                ];
            }
        }

        $count = 0;
        if (count($rows) > 0) {
            foreach ($rows as $result_row) {
                $count++;
                $result_row['status'] = 5;
                $result_row['visible'] = true;
                $result_row['icon'] = self::get_svg_icon('course', $result_row['title'],32);
                $result_row['icon_mobile'] = self::get_svg_icon('course', $result_row['title'],22, true);
                $result_row['url'] = api_get_path(WEB_PATH).'home/course/'.$result_row['course_code'].'&id_session='.$session_id;
                $coursePicSys = api_get_path(SYS_COURSE_PATH) . $result_row['course_code'] . '/course-pic.png';
                $result_row['image_url'] = file_exists($coursePicSys)
                    ? api_get_path(WEB_COURSE_PATH) . $result_row['course_code'] . '/course-pic.png'
                    : '';
                $result_row['position_number'] = $count-1;
                $result_row['course_coaches'] = $coachesMap[(int)$result_row['real_id']] ?? [];
                if ($count % 2 == 0) {
                    $result_row['ribbon'] = 'even';
                } else {
                    $result_row['ribbon'] = 'odd';
                }

                if($result_row['visible']){
                    if (!in_array($result_row['real_id'], $courses)) {
                        $position = $result_row['position'];
                        $insertionOrder = $result_row['insertion_order'];

                        if(!$position == '0'){
                            $myCourseList[$position] = $result_row;

                        } else {
                            if($count <= 1){
                                $myCourseList[0] = $result_row;
                                $myCourseList[0]['number'] = 0;
                                if($myCourseList[0]['course_code'] == 'INDUCCION'){
                                    $myCourseList[0]['icon'] = self::get_svg_icon('induccion', $result_row['title'],32);
                                }

                            } else {
                                $myCourseList[$insertionOrder] = $result_row;
                                $myCourseList[$insertionOrder]['number'] = $count-1;
                            }
                        }
                    }
                }


            }
        }

        if (!empty($myCourseList)) {
            ksort($myCourseList);
        }

        return $myCourseList;
    }

    public function get_sessions_by_user(
        $userId,
        $alls = false
    ): array
    {
        $sessionCategories = self::getSessionsByCategory($userId, false, $alls);

        $sessionArray = [];
        if (!empty($sessionCategories['categories'])) {
            foreach ($sessionCategories['categories'] as $category) {
                if (isset($category['sessions'])) {
                    foreach ($category['sessions'] as $session) {
                        $sessionArray[] = $session;
                    }
                }
            }
        }

        return $sessionArray;
    }

    public function getCertificatesInSessions($userId, $includeNonPublicCertificates = true): array
    {
        $userId = (int) $userId;
        $sessionList = [];
        $sessions = self::get_sessions_by_user($userId, true);

        foreach ($sessions as $session) {
            if (empty($session['courses'])) {
                continue;
            }

            $sessionCourses = SessionManager::get_course_list_by_session_id($session['id']);

            if (empty($sessionCourses)) {
                continue;
            }
            $courseList = [];
            $count = 0;
            $dateCertificateSession = '';
            foreach ($sessionCourses as $course) {
                $count++;
                if (!$includeNonPublicCertificates) {
                    $allowPublicCertificates = api_get_course_setting('allow_public_certificates');
                    if (empty($allowPublicCertificates)) {
                        continue;
                    }
                }

                $category = Category::load(
                    null,
                    null,
                    $course['code'],
                    null,
                    null,
                    $session['id']
                );

                if (empty($category)) {
                    continue;
                }

                if (!isset($category[0])) {
                    continue;
                }

                /** @var Category $category */
                $category = $category[0];

                if (empty($category->getGenerateCertificates())) {
                    continue;
                }

                $categoryId = $category->get_id();
                $certificateInfo = GradebookUtils::get_certificate_by_user_id(
                    $categoryId,
                    $userId
                );

                if (empty($certificateInfo)) {
                    continue;
                }
                if ($count % 2 == 0) {
                    $ribbon = 'even';
                } else {
                    $ribbon = 'odd';
                }
                $courseList[] = [
                    'id' => $course['id'],
                    'title' => $course['title'],
                    'code' => $course['code'],
                    'ribbon' => $ribbon,
                    'icon' => self::get_svg_icon('course', $course['title'],32),
                    'icon_mobile' => self::get_svg_icon('course', $course['title'],22, true),
                    'certificate' => [
                        'score' => $certificateInfo['score_certificate'],
                        'date' => api_format_date($certificateInfo['created_at'], DATE_FORMAT_SHORT),
                        'link_html' => api_get_path(WEB_PATH)."certificates/index.php?id={$certificateInfo['id']}&user_id={$userId}",
                        'link_share' => api_get_path(WEB_PLUGIN_PATH)."school/src/process.php?action=share&id={$certificateInfo['id']}",
                        'link_pdf' => api_get_path(WEB_PATH)."certificates/index.php?id={$certificateInfo['id']}&user_id={$userId}&action=export",
                    ],
                ];
                $dateCertificateSession = api_format_date($certificateInfo['created_at'], DATE_FORMAT_SHORT);

            }
            if(empty($courseList)){
                continue;
            }
            $sessionList[] = [
                'session_id' => intval($session['id']),
                'session_title' => $session['name'],
                'session_category_id' => $session['id_category'],
                'session_category' => $session['category'],
                'session_image' => self::get_svg_icon('course', $session['name'],32),
                'session_date_certificate' => $dateCertificateSession,
                'number_courses' => count($courseList),
                'courses' => $courseList
                ];

        }

        $groupedSessions = [];
        foreach ($sessionList as $session) {
            $category_id = $session['session_category_id'];
            $category_name = $session['session_category'];
            $nameImage = 'category_'.$session['session_category_id'];

            if (!isset($groupedSessions[$category_id])) {
                $groupedSessions[$category_id] = [
                    'category_id' => $category_id,
                    'category_name' => $category_name,
                    'category_image' => self::get_svg_icon($nameImage, $category_name, 50),
                    'sessions' => []
                ];
            }
            $groupedSessions[$category_id]['sessions'][] = [
                'id' => $session['session_id'],
                'name' => $session['session_title'],
                'session_image' => $session['session_image'],
                'date_certificate' => $session['session_date_certificate'],
                'number_courses' => $session['number_courses'],
                'courses' => $session['courses']
            ];
        }
        return $groupedSessions;
    }

    public function getAjaxMessages($userID, $cant = 5): array
    {

        $messageTable = Database::get_main_table(TABLE_MESSAGE);

        // Consulta con el COUNT y LIMIT
        $sql = "SELECT
                m.id,
                m.title,
                m.msg_status,
                m.send_date,
                m.user_sender_id,
                m.user_receiver_id
            FROM $messageTable m
            WHERE m.user_receiver_id = $userID AND m.msg_status = 1
            ORDER BY m.send_date DESC
            LIMIT $cant";

        $result = Database::query($sql);
        $messageList = [];

        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $userInfo = api_get_user_info($row['user_sender_id']);
            $title = Security::remove_XSS($row['title'], STUDENT, true);
            $title = cut($title, 80);

            if(is_null($userInfo['avatar'])){
                $avatar =  self::get_svg_icon('avatar', $userInfo['complete_name_with_username'] , 50);
            } else {
                $avatar = Display::img($userInfo['avatar'],$userInfo['complete_name_with_username'],['width' => 50, 'height' => 50, 'class' => 'rounded-circle user-avatar']);
            }

            $sendDate = api_format_date($row['send_date'], DATE_FORMAT_SHORT);
            $messageList[] = [
                'id' => $row['id'],
                'link' => '/notifications?action=view&id='.$row['id'],
                'title' => $title,
                'status' => $row['msg_status'],
                'send_date' => $sendDate,
                'user_avatar' => $avatar,
                'user_sender_id' => $userInfo['complete_name_with_username'],
                'user_receiver_id' => $row['user_receiver_id'],
            ];
        }

        $sqlTotal = "SELECT COUNT(*) as total_messages
                 FROM $messageTable m
                 WHERE m.user_receiver_id = $userID AND m.msg_status = 1";

        $resultTotal = Database::query($sqlTotal);
        $rowTotal = Database::fetch_array($resultTotal, 'ASSOC');
        $totalMessages = $rowTotal['total_messages'];

        return  [
            'messages' => $messageList,
            'totalMessages' => $totalMessages
        ];
    }

    public function getMessagesCount($userID, $all = false, $status = 1)
    {
        $messageTable = Database::get_main_table(TABLE_MESSAGE);
        $sql = "SELECT
                COUNT(*) AS total_messages
                FROM $messageTable m
                WHERE user_receiver_id = $userID ";

        if(!$all){
            $sql.= " AND msg_status = $status";
        }

        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');
        return $row['total_messages'];
    }

    public function getMessages($userID, $page = 1, $perPage = 10, $all = false, $status = 1): array
    {
        $offset = ($page - 1) * $perPage;
        $messageTable = Database::get_main_table(TABLE_MESSAGE);
        $sql = "SELECT
                m.id,
                m.title,
                m.msg_status,
                m.send_date,
                m.user_sender_id,
                m.user_receiver_id
                FROM $messageTable m
                WHERE user_receiver_id = $userID ";

        if(!$all){
            $sql.= " AND msg_status = $status ";
        }

        $sql .= " ORDER BY send_date DESC LIMIT $offset, $perPage";

        $result = Database::query($sql);

        $messageList = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {

            $userInfo = api_get_user_info($row['user_sender_id']);
            $typeMessage = $row['type'] ?? null;
            $title = Security::remove_XSS($row['title'], STUDENT, true);
            $title = cut($title, 80);
            $msgTypeLang = '';

            switch ($typeMessage){
                case MESSAGE_TYPE_COURSE_WORK:
                    $msgTypeLang = '<span title="'.$this->get_lang('CourseActivityMessage').'"><i class="fas fa-pencil-alt fa-lg"></i></span>';
                    break;
                case MESSAGE_TYPE_COURSE_EXERCISE:
                    $icon = Display::return_icon('quiz.png', get_lang('Exercise'));
                    $msgTypeLang = $icon;
                    break;
                case MESSAGE_TYPE_COURSE_FORUM:
                    $icon = '<span title="'.$this->get_lang('ForumMessage').'"><i class="fas fa-comments fa-lg"></i></span>';
                    $msgTypeLang = $icon;
                    break;
                case MESSAGE_TYPE_COURSE_ANNOUNCEMENT:
                    $icon = Display::return_icon('valves.png', get_lang('Announcements'));
                    $msgTypeLang = $icon;
                    break;
                case MESSAGE_TYPE_COURSE_SURVEY:
                    $icon = Display::return_icon('survey.png', get_lang('Survey'));
                    $msgTypeLang = $icon;
                    break;
                case MESSAGE_TYPE_SESSION_ANNOUNCEMENT:
                    $msgTypeLang = '<span title="'.$this->get_lang('PlatformMessage').'"><i class="fas fa-bell fa-lg"></i></span>';
                    break;
            }

            if(is_null($userInfo['avatar'])){
                $avatar =  self::get_svg_icon('avatar', $userInfo['complete_name_with_username'] , 50);
            } else {
                $avatar = Display::img($userInfo['avatar'],$userInfo['complete_name_with_username'],['width' => 50, 'height' => 50, 'class' => 'rounded-circle user-avatar']);
            }

            $class = 'message-read';
            $rowClass = 'table-read';
            $action = '<a title="'.$this->get_lang('MarkAsUnread').'" href="/notifications?view=all&action=mark_as_unread&id[]='.$row['id'].'"><i class="far fa-envelope-open fa-lg"></i></a>';
            if($row['msg_status'] == 1){
                $class = 'message-unread';
                $rowClass = 'table-unread';
                $action = '<a title="'.$this->get_lang('MarkAsRead').'" href="/notifications?action=mark_as_read&id[]='.$row['id'].'"><i class="fas fa-envelope fa-lg"></i></a>';
            }

            $inputID = '<input type="checkbox" name="id[]" value="'.$row['id'].'" />';

            $sendDate = api_format_date($row['send_date'], DATE_FORMAT_SHORT);
            $messageList[] = [
                'id' => $row['id'],
                'check_id' => $inputID,
                'link' => '/notifications?action=view&id='.$row['id'],
                'title' => $title,
                'status' => $row['msg_status'],
                'send_date' => $sendDate,
                'type' => $msgTypeLang,
                'user_avatar' => $avatar,
                'user_sender_id' => $userInfo['complete_name_with_username'],
                'user_receiver_id' => $row['user_receiver_id'],
                'class' => $class,
                'row' => $rowClass,
                'action' => $action,
            ];
        }

        $sqlTotal = "SELECT COUNT(*) as total_messages FROM $messageTable m WHERE user_receiver_id = $userID ";

        if(!$all){
            $sqlTotal.= " AND msg_status = $status ";
        }

        $result = Database::query($sqlTotal);
        $row = Database::fetch_array($result, 'ASSOC');
        $totalMessages = $row['total_messages'];
        $totalPages = ceil($totalMessages / $perPage);

        return [
            'messages' => $messageList,
            'pagination' => [
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'totalMessages' => $totalMessages,
            ]
        ];

    }

    public function viewMessage($messageId, $type): array
    {
        if (empty($messageId) || empty($type)) {
            return [];
        }

        $currentUserId = api_get_user_id();
        $table = Database::get_main_table(TABLE_MESSAGE);
        $status = 0;

        switch ($type) {
            case MessageManager::MESSAGE_TYPE_OUTBOX:
                $status = MESSAGE_STATUS_OUTBOX;
                $userCondition = " m.user_sender_id = $currentUserId AND ";
                break;
            case MessageManager::MESSAGE_TYPE_INBOX:
                $status = MESSAGE_STATUS_NEW;
                $userCondition = " m.user_receiver_id = $currentUserId AND ";

                $query = "UPDATE $table SET
                          msg_status = '".MESSAGE_STATUS_NEW."'
                          WHERE id = $messageId ";
                Database::query($query);
                break;
            case MessageManager::MESSAGE_TYPE_PROMOTED:
                $status = MESSAGE_STATUS_PROMOTED;
                $userCondition = " m.user_receiver_id = $currentUserId AND ";
                break;
        }
        if (empty($userCondition)) {
            return [];
        }
        $query = "SELECT * FROM $table m
                  WHERE
                    m.id = $messageId AND
                    $userCondition
                    m.msg_status = $status";

        $result = Database::query($query);
        $row = Database::fetch_array($result, 'ASSOC');

        if (empty($row)) {
            return [];
        }
        $typeMessage = !empty($row['type'])? $row['type'] : 0;

        $user_sender_id = $row['user_sender_id'];
        $fromUser = api_get_user_info($user_sender_id);
        $name = $userImage = '';
        if (!empty($user_sender_id) && !empty($fromUser)) {
            $name = $fromUser['firstName'].' '.$fromUser['lastName'];
            $userImage = Display::img(
                $fromUser['avatar_small'],
                $name,
                ['title' => $name, 'class' => 'rounded-circle', 'style' => 'max-width:32px'],
                false
            );
        }

        $receiverUserInfo = [];
        if (!empty($row['user_receiver_id'])) {
            $receiverUserInfo = api_get_user_info($row['user_receiver_id']);
        }
        $messageInfo = '';
        switch ($type) {
            case MessageManager::MESSAGE_TYPE_INBOX:
                $messageInfo = $userImage.'&nbsp;'.$name;
                break;
            case MessageManager::MESSAGE_TYPE_OUTBOX:
                $messageInfo= get_lang('From').':&nbsp;'.$name.'</b> '.api_strtolower(get_lang('To')).' <b>'.
                    $receiverUserInfo['complete_name_with_username'].'</b>';
                break;
        }

        // get file attachments by message id
        $files_attachments = MessageManager::getAttachmentLinkList($messageId, $type);

        $row['content'] = str_replace('</br>', '<br />', $row['content']);
        $title = Security::remove_XSS($row['title'], STUDENT, true);
        $content = Security::remove_XSS($row['content'], STUDENT, true);
        $sendDate = Display::dateToStringAgoAndLongDate($row['send_date']);
        $sessionName = api_get_session_name($row['session_id']);

        $message = [
            'title' => $title,
            'content' => $content,
            'send_date' => $sendDate,
            'date' => $this->formatDateToSpanish($row['send_date']),
            'info'=> $messageInfo,
            'type' => $typeMessage,
            'status' => $status,
            'files_attachments' => $files_attachments,
            'user_sender_id' => $user_sender_id,
            'user_avatar' => $userImage,
            'session_title' => self::get_svg_icon('course_white', $title,32) .' | '. $sessionName,
            'session_title_mobile' => $sessionName,
        ];

        return [
            'message' => $message,
        ];

    }
    public function getMenus(string $currentSection = ''): array
    {
        $userInfo = api_get_user_info();
        $isAdmin            = api_is_platform_admin();
        $isSecretary        = !$isAdmin && ($userInfo && (int) $userInfo['status'] === SCHOOL_SECRETARY);
        $isAdminOrSecretary = $isAdmin || $isSecretary;
        $isStudent          = $userInfo && (int) $userInfo['status'] === STUDENT;
        $isTeacherUser      = $userInfo && (int) $userInfo['status'] === COURSEMANAGER;
        $canAccessPayments  = $isAdminOrSecretary || $isStudent;

        // Secretary is restricted to: Dashboard (home), Payments, Products, Matricula
        $menus = [
            [
                'id' => 0,
                'name' => 'dashboard',
                'label' => $this->get_lang('Dashboard'),
                'current' => $currentSection === 'dashboard',
                'icon' => 'home',
                'class' => $currentSection === 'dashboard' ? 'active':'',
                'url' => '/dashboard',
                'items' => []
            ],
        ];

        // Courses: not shown to secretary
        if (!$isSecretary && $this->getSchoolSetting('module_courses') !== '0') {
            $menus[] = [
                'id' => 1,
                'name' => 'courses',
                'label' => $this->get_lang('MyCourses'),
                'current' => $currentSection === 'courses',
                'icon' => 'book-open',
                'class' => $currentSection === 'courses' ? 'active':'',
                'url' => '/courses',
                'items' => []
            ];
        }

        // Mi Aula: visible for teachers, students and admin (NOT secretary)
        if ($this->get('show_my_aula') !== 'false' && !$isSecretary && ($isAdmin || $isTeacherUser || $isStudent) && $this->getSchoolSetting('module_my_aula') !== '0') {
            $myAulaActive = in_array($currentSection, ['my-classroom', 'my-classroom-alumnos', 'my-classroom-schedule', 'my-classroom-recursos', 'my-classroom-registro', 'my-classroom-registro-notas']);

            $myAulaItems = [
                [
                    'name'    => 'my-aula-plan',
                    'label'   => 'Calendario Mensual',
                    'url'     => '/my-aula',
                    'current' => $currentSection === 'my-classroom',
                ],
            ];

            // "Mis Alumnos" only for admin and teacher
            if (api_is_platform_admin() || $isTeacherUser) {
                $myAulaItems[] = [
                    'name'    => 'my-aula-alumnos',
                    'label'   => 'Mis Alumnos',
                    'url'     => '/my-aula/mis-alumnos',
                    'current' => $currentSection === 'my-classroom-alumnos',
                ];
            }

            // "Horario de cursos" visible for admin, teacher and student
            $myAulaItems[] = [
                'name'    => 'my-aula-horario',
                'label'   => 'Horario de cursos',
                'url'     => '/my-aula/horario',
                'current' => $currentSection === 'my-classroom-schedule',
            ];

            // "Distribuir recursos" only for admin and teacher (tutor/docente)
            if (api_is_platform_admin() || $isTeacherUser) {
                $myAulaItems[] = [
                    'name'    => 'my-aula-recursos',
                    'label'   => 'Distribuir recursos',
                    'url'     => '/my-aula/recursos',
                    'current' => $currentSection === 'my-classroom-recursos',
                ];
            }

            // "Registro Auxiliar" only for admin and teacher
            if (api_is_platform_admin() || $isTeacherUser) {
                $myAulaItems[] = [
                    'name'    => 'my-aula-registro',
                    'label'   => 'Registro Auxiliar',
                    'url'     => '/my-aula/registro',
                    'current' => in_array($currentSection, ['my-classroom-registro', 'my-classroom-registro-notas']),
                ];
            }

            $menus[] = [
                'id'      => 12,
                'name'    => 'my-classroom',
                'label'   => 'Mi Aula',
                'current' => $myAulaActive,
                'icon'    => 'chalkboard-teacher',
                'class'   => $myAulaActive ? 'show' : '',
                'url'     => '/my-aula',
                'items'   => $myAulaItems,
            ];
        }

        // Supervisión: visible only for teachers who are supervisors of at least one classroom
        if ($isTeacherUser && !$isAdmin) {
            $yearTbl  = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
            $clsTbl   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM);
            $menuUid  = (int) api_get_user_id();
            $ayRow    = Database::fetch_array(
                Database::query("SELECT id FROM $yearTbl WHERE active = 1 LIMIT 1"),
                'ASSOC'
            );
            $ayId = $ayRow ? (int) $ayRow['id'] : 0;
            $isSup = false;
            if ($ayId > 0 && $menuUid > 0) {
                $supRes = Database::query(
                    "SELECT id FROM $clsTbl WHERE supervisor_id = $menuUid AND academic_year_id = $ayId LIMIT 1"
                );
                $isSup = Database::num_rows($supRes) > 0;
            }
            if ($isSup) {
                $supervisionActive = $currentSection === 'supervision';
                $menus[] = [
                    'id'      => 25,
                    'name'    => 'supervision',
                    'label'   => 'Supervisión',
                    'current' => $supervisionActive,
                    'icon'    => 'user-shield',
                    'class'   => $supervisionActive ? 'active' : '',
                    'url'     => '/supervision',
                    'items'   => [],
                ];
            }
        }

        // Notifications, Certificates, Help, Shopping, Attendance: hidden from secretary
        if (!$isSecretary) {
            if ($this->get('show_notifications') !== 'false') {
                $menus[] = [
                    'id' => 2,
                    'name' => 'notifications',
                    'label' => $this->get_lang('MyNotifications'),
                    'current' => false,
                    'icon' => 'bell',
                    'class' => $currentSection === 'notifications' ? 'active':'',
                    'url' => '/notifications',
                    'items' => []
                ];
            }

            if ($this->get('show_certificates') == 'true') {
                $menus[] = [
                    'id' => 3,
                    'name' => 'certificates',
                    'label' => $this->get_lang('MyCertificates'),
                    'current' => false,
                    'icon' => 'file',
                    'url' => '/certified',
                    'class' => $currentSection === 'certificates' ? 'active':'',
                    'items' => []
                ];
            }

            if ($this->get('show_help') !== 'false') {
                $menus[] = [
                    'id' => 4,
                    'name' => 'help',
                    'label' => $this->get_lang('Help'),
                    'current' => false,
                    'icon' => 'question-circle',
                    'url' => '/help',
                    'class' => $currentSection === 'help' ? 'active':'',
                    'items' => []
                ];
            }

            if ($this->get('activate_shopping') !== 'false' && api_get_user_status() != STUDENT) {
                $menus[] = [
                    'id' => 5,
                    'name' => 'shopping',
                    'label' => $this->get_lang('BuyCourses'),
                    'current' => false,
                    'icon' => 'shopping-cart',
                    'url' => '/shopping',
                    'class' => $currentSection === 'shopping' ? 'active':'',
                    'items' => []
                ];
            }

            $attendanceItems = [];
            if ($isAdmin) {
                $attendanceItems = [
                    ['name' => 'attendance-today',           'label' => $this->get_lang('TodayAttendance'),    'url' => '/attendance/today'],
                    ['name' => 'attendance-manual',          'label' => $this->get_lang('AttendancePersonal'), 'url' => '/attendance/manual'],
                    ['name' => 'attendance-manual-students', 'label' => $this->get_lang('AttendanceStudents'),  'url' => '/attendance/manual_students'],
                    ['name' => 'attendance-schedules',       'label' => $this->get_lang('Schedules'),           'url' => '/attendance/schedules'],
                    ['name' => 'attendance-reports',         'label' => $this->get_lang('Reports'),             'url' => '/attendance/reports'],
                    ['name' => 'attendance-calendar',        'label' => $this->get_lang('AttendanceCalendar'),  'url' => '/attendance/calendar'],
                    ['name' => 'attendance-my',              'label' => $this->get_lang('MyAttendance'),        'url' => '/attendance/my'],
                ];
            } else {
                $attendanceItems = [
                    ['name' => 'attendance-my', 'label' => $this->get_lang('MyAttendance'), 'url' => '/attendance/my'],
                ];
            }

            if ($this->getSchoolSetting('module_attendance') !== '0') {
                $menus[] = [
                    'id' => 6,
                    'name' => 'attendance',
                    'label' => $this->get_lang('Attendance'),
                    'current' => $currentSection === 'attendance',
                    'icon' => 'clipboard-check',
                    'class' => $currentSection === 'attendance' ? 'show' : '',
                    'url' => '/attendance',
                    'items' => $attendanceItems
                ];
            }
        }

        // Payments & Products: only admin, secretary and student

        if ($canAccessPayments) {
            if ($this->getSchoolSetting('module_payments') !== '0') {
                $paymentItems = [];
                if ($isAdminOrSecretary) {
                    $paymentItems = [
                        ['name' => 'payments-periods', 'label' => $this->get_lang('PaymentPeriods'), 'url' => '/payments'],
                        ['name' => 'payments-pricing', 'label' => $this->get_lang('Pricing'), 'url' => '/payments/pricing'],
                        ['name' => 'payments-discounts', 'label' => $this->get_lang('Discounts'), 'url' => '/payments/discounts'],
                        ['name' => 'payments-reports', 'label' => $this->get_lang('PaymentReports'), 'url' => '/payments/reports'],
                    ];
                }
                $menus[] = [
                    'id' => 7,
                    'name' => 'payments',
                    'label' => $this->get_lang('Payments'),
                    'current' => $currentSection === 'payments',
                    'icon' => 'money-bill-wave',
                    'class' => $currentSection === 'payments' ? 'show' : '',
                    'url' => $isAdminOrSecretary ? '/payments' : '/payments/my',
                    'items' => $paymentItems
                ];
            }

            if ($isAdminOrSecretary && $this->getSchoolSetting('module_products') !== '0') {
                $menus[] = [
                    'id' => 8,
                    'name' => 'products',
                    'label' => $this->get_lang('Products'),
                    'current' => $currentSection === 'products',
                    'icon' => 'box-open',
                    'class' => $currentSection === 'products' ? 'show' : '',
                    'url' => '/products',
                    'items' => [
                        ['name' => 'products-catalog', 'label' => $this->get_lang('ProductCatalog'), 'url' => '/products'],
                        ['name' => 'products-categories', 'label' => $this->get_lang('Categories'), 'url' => '/products/categories'],
                        ['name' => 'products-sell', 'label' => $this->get_lang('SellProduct'), 'url' => '/products/sell'],
                        ['name' => 'products-sales', 'label' => $this->get_lang('SalesHistory'), 'url' => '/products/sales'],
                    ]
                ];
            }
        }

        // Matricula menu (admin and secretary only)
        if ($isAdminOrSecretary && $this->getSchoolSetting('module_matricula') !== '0') {
            $menus[] = [
                'id' => 11,
                'name' => 'matricula',
                'label' => $this->get_lang('Enrollment'),
                'current' => $currentSection === 'matricula',
                'icon' => 'user-plus',
                'class' => $currentSection === 'matricula' ? 'show' : '',
                'url' => '/matricula',
                'items' => [
                    ['name' => 'matricula-list',      'label' => $this->get_lang('EnrollmentList'),          'url' => '/matricula'],
                    ['name' => 'matricula-alumnos',   'label' => $this->get_lang('Students'),       'url' => '/matricula/alumnos'],
                ]
            ];
        }

        // Academic menu: admin only (secretary excluded)
        if ($isAdmin && $this->getSchoolSetting('module_academic') !== '0') {
            $academicItems = [
                ['name' => 'academic-classrooms', 'label' => $this->get_lang('Classrooms'), 'url' => '/academic'],
                ['name' => 'academic-settings',   'label' => $this->get_lang('AcademicSettings'), 'url' => '/academic/settings'],
                ['name' => 'academic-curricula',  'label' => $this->get_lang('CurricularAreas'), 'url' => '/academic/curricula'],
                ['name' => 'academic-periods',    'label' => 'Períodos / Bimestres', 'url' => '/academic/periods', 'current' => $currentSection === 'academic-periods'],
            ];
            $menus[] = [
                'id' => 9,
                'name' => 'academic',
                'label' => $this->get_lang('Academic'),
                'current' => $currentSection === 'academic',
                'icon' => 'school',
                'class' => $currentSection === 'academic' ? 'show' : '',
                'url' => '/academic',
                'items' => $academicItems
            ];
        }

        // Soporte: visible para todos los usuarios
        if ($this->getSchoolSetting('module_support') !== '0') {
            $supportActive = in_array($currentSection, ['support', 'support-settings']);
            $supportItems  = [];
            if ($isAdmin) {
                $supportItems[] = ['name' => 'support-list',     'label' => 'Tickets',              'url' => '/support',          'current' => $currentSection === 'support'];
                $supportItems[] = ['name' => 'support-settings', 'label' => 'Configuración',        'url' => '/support/settings', 'current' => $currentSection === 'support-settings'];
            }
            $menus[] = [
                'id'      => 30,
                'name'    => 'support',
                'label'   => $this->get_lang('SupportTickets'),
                'current' => $supportActive,
                'icon'    => 'headset',
                'class'   => $supportActive ? 'show' : '',
                'url'     => '/support',
                'items'   => $supportItems,
            ];
        }

        if (api_is_platform_admin()) {
            $menus[] = [
                'id' => 10,
                'name' => 'admin',
                'label' => 'Administración',
                'current' => $currentSection === 'admin',
                'icon' => 'cog',
                'url' => '/school-admin',
                'class' => $currentSection === 'admin' ? 'show' : '',
                'items' => [
                    ['name' => 'admin-personalizacion', 'label' => 'Personalización', 'url' => '/school-admin'],
                    ['name' => 'admin-usuarios', 'label' => 'Usuarios', 'url' => '/admin/usuarios'],
                    ['name' => 'admin-google-sync', 'label' => 'Google Workspace', 'url' => '/admin/google-sync'],
                    ['name' => 'admin-settings', 'label' => 'Configuración del Sistema', 'url' => '/school-admin/settings'],
                    ['name' => 'admin-reglamento', 'label' => $this->get_lang('ReglamentoInterno'), 'url' => '/admin/reglamento', 'current' => $currentSection === 'admin-reglamento'],
                ]
            ];
        }



        return array_values($menus);
    }
    public function is_platform_authentication(string $auth_source): bool
    {
        return $auth_source === 'platform';
    }

    public function is_profile_editable(): bool
    {
        if (isset($GLOBALS['profileIsEditable'])) {
            return (bool) $GLOBALS['profileIsEditable'];
        }

        return true;
    }
    public function getTagsSession($idSession): string
    {
        if (empty($idSession)) {
            return '';
        }
        $tagsTable = Database::get_main_table(self::TABLE_SHORTIFY_TAGS);
        $tagsTableUrls = Database::get_main_table(self::TABLE_SHORTIFY_URL_TAGS);
        $sql = "SELECT pst.id, pst.tag FROM session s
                INNER JOIN  $tagsTableUrls psut ON s.reference_session = psut.reference
                INNER JOIN $tagsTable pst ON pst.id = psut.tag_id
                WHERE s.id = $idSession; ";

        $result = Database::query($sql);

        $tags = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $tags[$row['id']] = $row['tag'];
        }
        return implode(' | ', array_map('ucfirst', array_map('strtolower', $tags)));
    }

    /**
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Doctrine\ORM\TransactionRequiredException
     * @throws \Doctrine\ORM\ORMException
     */
    public function getInfoSession($item): array
    {
        if(empty($item)){
            return [];
        }
        $session = api_get_session_info($item);

        $em = Database::getManager();
        /** @var Session $session */
        $sessionEntity = $em->find('ChamiloCoreBundle:Session', $item);

        $courses = self::getSessionCourseList($sessionEntity);
        $n_course = count($courses);

        if ($n_course == 1) {
            $session['image'] = api_get_path(WEB_APP_PATH) . 'upload/import/' . $courses[0]['code'] . '.png';
        }

        $lists = self::getDescriptionCourse($session['id'], $courses[0]['id'],8);

        if(empty($session)){
            return [];
        }
        $category = self::getSessionCategoryID($session['id']);
        $sessionField = new ExtraFieldValue('session');
        $extraFieldData = $sessionField->getAllValuesForAnItem($item, null, true);
        $displayCategory = $category;
        $tags = '';
        $enabledPluginTags = api_get_plugin_setting('shortify', 'shortify_tool_enable');
        if($enabledPluginTags === 'true'){
            $tags = $this->getTagsSession($session['id']);
        }
        return [
            'id' => $session['id'],
            'name' => $session['name'],
            'description' => ucfirst(strtolower(strip_tags($session['description']))),
            'display_start_date' => $session['display_start_date_to_local_time'],
            'display_end_date' => $session['display_end_date_to_local_time'],
            'session_category_id' => $session['session_category_id'],
            'tags' => $tags,
            'session_category' => $category,
            'display_category' => $displayCategory,
            'n_courses' => $n_course,
            'image' => $session['image'] ?? '',
            'courses' => $courses,
            'link' => api_get_path(WEB_PATH).'session/'.$session['id'].'/about',
            'extra_fields' => $extraFieldData,
            'reference_session' => $session['reference_session'] ?? '',
            'calendar_course' => $lists,
        ];
    }

    function getSessionCourseList(Session $session): array
    {
        $return = [];
        $sessionID = $session->getId();
        foreach ($session->getCourses() as $sessionCourse) {
            /** @var Course $course */
            $course = $sessionCourse->getCourse();
            $courseID = $course->getId();
            $lists = self::getDescriptionCourse($sessionID, $courseID,8);
            $return[] = [
                'id' => $courseID,
                'name' => $course->getTitle(),
                'code' => $course->getCode(),
                'calendar' => $lists
            ];
        }

        return $return;
    }

    public function getSessionCategoryID($idCategory):string
    {
        $table_session_category = Database::get_main_table(TABLE_MAIN_SESSION_CATEGORY);
        $table_session = Database::get_main_table(TABLE_MAIN_SESSION);
        $sql = "SELECT sc.name FROM $table_session s INNER JOIN $table_session_category sc ON sc.id = s.session_category_id WHERE s.id = $idCategory;";
        $result = Database::query($sql);
        $category = $this->get_lang("Training");
        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                $category = $row['name'];
            }
        }

        return  $category;
    }

    public function formatDateShortEs($date, $large = false): string
    {
        $monthsShorts = [
            'Jan' => 'Ene', 'Feb' => 'Feb', 'Mar' => 'Mar',
            'Apr' => 'Abr', 'May' => 'May', 'Jun' => 'Jun',
            'Jul' => 'Jul', 'Aug' => 'Ago', 'Sep' => 'Sep',
            'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Dic'
        ];

        $monthsLarge = [
            'Jan' => 'Enero', 'Feb' => 'Febrero', 'Mar' => 'Marzo',
            'Apr' => 'Abril', 'May' => 'Mayo', 'Jun' => 'Junio',
            'Jul' => 'Julio', 'Aug' => 'Agosto', 'Sep' => 'Septiembre',
            'Oct' => 'Octubre', 'Nov' => 'Noviembre', 'Dec' => 'Diciembre'
        ];

        if($large){
            return str_replace(array_keys($monthsLarge), array_values($monthsLarge), $date);
        } else {
            return str_replace(array_keys($monthsShorts), array_values($monthsShorts), $date);
        }

    }
    public function formatDateEs($date): string
    {
        $dateTime = new DateTime($date);

        $dias = [
            'Monday'    => 'lunes',
            'Tuesday'   => 'martes',
            'Wednesday' => 'miércoles',
            'Thursday'  => 'jueves',
            'Friday'    => 'viernes',
            'Saturday'  => 'sábado',
            'Sunday'    => 'domingo'
        ];

        $meses = [
            1  => 'enero',
            2  => 'febrero',
            3  => 'marzo',
            4  => 'abril',
            5  => 'mayo',
            6  => 'junio',
            7  => 'julio',
            8  => 'agosto',
            9  => 'septiembre',
            10 => 'octubre',
            11 => 'noviembre',
            12 => 'diciembre'
        ];

        $diaSemana = $dias[$dateTime->format('l')];
        $diaNumero = $dateTime->format('d');
        $mes = $meses[(int)$dateTime->format('m')];
        $anio = $dateTime->format('Y');

        $texto = "$diaSemana $diaNumero de $mes $anio";

        // Capitalizar la primera letra
        return ucfirst($texto);
    }

    /**
     * Actualiza el auth_source de un usuario
     *
     * @param int $userId ID del usuario
     * @param string $authSource Fuente de autenticación (ej: 'oauth2-google', 'platform', 'ldap')
     * @return bool true si se actualizó correctamente, false en caso contrario
     */
    function updateUserAuthSource($userId, $authSource): bool
    {
        $userId = (int) $userId;
        $authSource = Database::escape_string($authSource);

        if (empty($userId) || $userId <= 0) {
            return false;
        }

        if (empty($authSource)) {
            return false;
        }

        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $sql = "UPDATE $userTable
            SET auth_source = '$authSource'
            WHERE id = $userId";

        $result = Database::query($sql);

        return $result !== false;
    }

    public function getSessionTabURL($referenceSession)
    {
        if (empty($referenceSession)) {
            return '#';
        }
        $tagsTableUrls = Database::get_main_table(self::TABLE_SHORTIFY_URL);
        $sql = "SELECT psu.url_pdf FROM $tagsTableUrls psu WHERE psu.reference = '".$referenceSession ."'";
        $result = Database::query($sql);
        $url = Database::fetch_array($result);
        if($url){
            return  $url['url_pdf'];
        } else {
            return '#';
        }

    }
    public function getDescriptionCourse($sessionID, $courseID, $type = null, $term = null): array
    {
        if (empty($sessionID) || empty($courseID)) {
            return [];
        }
        $tableCourseDescription = Database::get_course_table(TABLE_COURSE_DESCRIPTION);
        $sql = "SELECT cc.* FROM $tableCourseDescription cc
                WHERE cc.c_id = $courseID ";
        if(!empty($type)){
            $sql .= " AND cc.description_type = $type ";
        }
        if(!empty($term)){
            $sql.= " AND cc.title LIKE '%".$term."%'";
        }

        $result = Database::query($sql);
        $description = [];
        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                if($row['session_id'] == $sessionID || $row['session_id'] == 0){
                    $description[] = [
                        'id' => $row['id'],
                        'title' => $row['title'],
                        'description_type' => $row['description_type'],
                        'content' => $row['content']
                    ];
                }
            }
        }

        return  $description;
    }

    public function getTags(): array
    {
        $tagsTable = Database::get_main_table(self::TABLE_SHORTIFY_TAGS);
        $sql = "SELECT * FROM $tagsTable pst";
        $result = Database::query($sql);
        $tags = [
            '-1' => $this->get_lang('All')
        ];
        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                $tags[$row['id']] = $row['tag'];
            }
        }
        return  $tags;
    }
    public function getSearchCourse($name): array
    {
        $yesterdayDateOne = date('Y-m-d', strtotime("+0 day"));
        $yesterdayDateTwo = date('Y-m-d', strtotime("+1 day"));
        $sessionTable = Database::get_main_table(TABLE_MAIN_SESSION);
        $itemTable = Database::get_main_table(self::TABLE_BUYCOURSE_ITEM);
        $urlsTable = Database::get_main_table(self::TABLE_SHORTIFY_URL);
        $sql = "SELECT s.id, s.name, s.description, s.session_category_id, s.reference_session, psu.ordering FROM $sessionTable s
                INNER JOIN $itemTable i ON s.id = i.product_id
                INNER JOIN $urlsTable psu ON s.reference_session = psu.reference
                WHERE i.product_type = '2'
                AND s.sale_start_date <= '".$yesterdayDateOne."'
                AND '".$yesterdayDateTwo."' <= s.sale_end_date
                AND s.name LIKE '%".$name."%'
                ORDER BY psu.ordering ASC";

        $result = Database::query($sql);
        $sessions = [];

        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                $session = SessionManager::fetch($row['id']);
                $sessionField = new ExtraField('session');
                $extraFieldData = $sessionField->getDataAndFormattedValues($row['id']);
                $ResultExtraField = [];
                foreach ($extraFieldData as $item) {
                    if ($item['variable'] === 'image') {
                        // Extraer la URL de la imagen desde el atributo href
                        preg_match('/href="([^"]+)"/', $item['value'], $matches);
                        $ResultExtraField['image'] = $matches[1] ?? null;
                    } elseif ($item['variable'] === 'video_url_session') {
                        $ResultExtraField['video'] = $item['value'];
                    }
                }
                $session['ordering'] = intval($row['ordering']);
                $session['url'] = api_get_path(WEB_PATH).'view/course/'. $row['id'];
                $session['extra'] = $ResultExtraField;
                $session['description'] = ucfirst(strtolower(strip_tags($session['description'])));
                $sessions[] = $session;
            }
        }
        return $sessions;
    }
    private function filterSessionList( $categoryID = 0, $filterTag = -1): array
    {
        $itemTable = Database::get_main_table(self::TABLE_BUYCOURSE_ITEM);
        $urlsTable = Database::get_main_table(self::TABLE_SHORTIFY_URL);
        $sessionTable = Database::get_main_table(TABLE_MAIN_SESSION);
        $urlTagsTable = Database::get_main_table(self::TABLE_SHORTIFY_URL_TAGS);

        $yesterdayDateOne = date('Y-m-d', strtotime("+0 day"));
        $yesterdayDateTwo = date('Y-m-d', strtotime("+1 day"));

        $sql = "SELECT s.id, s.reference_session, psu.reference, psu.ordering,
                GROUP_CONCAT(psut.tag_id ORDER BY psut.tag_id ASC) AS tag_ids FROM $sessionTable s
                INNER JOIN $itemTable i ON s.id = i.product_id
                INNER JOIN $urlsTable psu ON s.reference_session = psu.reference
                LEFT JOIN $urlTagsTable psut ON psut.reference = s.reference_session ";
        $sql.= "WHERE i.product_type = '2' AND s.session_category_id = '".$categoryID."'
                AND s.sale_start_date <= '".$yesterdayDateOne."' AND '".$yesterdayDateTwo."' <= s.sale_end_date ";

        if ($filterTag != -1 && $filterTag != 0) {
            $sql.= "AND psut.tag_id = '".$filterTag."' ";
        }

        $sql.= "GROUP BY s.id, s.reference_session, psu.reference, psu.ordering ORDER BY psu.ordering ASC ";

        $result = Database::query($sql);

        $sessionIds = [];
        if (Database::num_rows($result) > 0) {
            while ($row = Database::fetch_array($result)) {
                $sessionIds[] = [
                    'id' => $row['id'],
                    'reference' => $row['reference'],
                    'ordering' => $row['ordering']
                ];
            }
        }
        $sessions = [];
        foreach ($sessionIds as $sessionId) {
            $sessions[] = Database::getManager()->find(
                'ChamiloCoreBundle:Session',
                $sessionId['id']
            );
        }
        return $sessions;
    }

    /**
     * @throws \Doctrine\ORM\OptimisticLockException
     * @throws \Doctrine\ORM\TransactionRequiredException
     * @throws \Doctrine\ORM\ORMException
     */
    public function getCoursesByFiltering ($categoryID, $filterTag): array
    {

        $buy = BuyCoursesPlugin::create();
        $sessionCatalog = [];

        $sessions = $this->filterSessionList($categoryID, $filterTag);

        foreach ($sessions as $session) {
            $sessionCourses = $session->getCourses();
            if (empty($sessionCourses)) {
                continue;
            }

            $item = $buy->getItemByProduct(
                $session->getId(),
                $buy::PRODUCT_TYPE_SESSION
            );

            if (empty($item)) {
                continue;
            }

            $sessionData = $buy->getSessionInfo($session->getId());
            $sessionData['coach'] = $session->getGeneralCoach()->getCompleteName();
            $sessionData['enrolled'] = $buy->getUserStatusForSession(
                api_get_user_id(),
                $session
            );
            $sessionData['category_id'] = $session->getCategory()->getId();
            $sessionData['courses'] = [];

            foreach ($sessionCourses as $sessionCourse) {
                $course = $sessionCourse->getCourse();
                $sessionCourseData = [
                    'title' => $course->getTitle(),
                    'coaches' => [],
                ];
                $userCourseSubscriptions = $session->getUserCourseSubscriptionsByStatus(
                    $course,
                    Chamilo\CoreBundle\Entity\Session::COACH
                );

                foreach ($userCourseSubscriptions as $userCourseSubscription) {
                    $user = $userCourseSubscription->getUser();
                    $sessionCourseData['coaches'][] = $user->getCompleteName();
                }

                $sessionData['courses'][] = $sessionCourseData;
            }
            $sessionCatalog[] = $sessionData;
        }

        return $sessionCatalog;

    }

    public function getToolsCourseHome($sessionId, $courseId): array
    {
        $session = $this->getInfoSession($sessionId);
        $cidReq = api_get_cidreq();
        $tools = CourseHome::get_tools_category(
            TOOL_STUDENT_VIEW,
            $courseId,
            $sessionId
        );

        $course = api_get_course_info_by_id($courseId);
        $textCalendar = self::getDescriptionCourse($sessionId, $courseId,8,'Calendario');

        $calendarCourseHTML = '<ul class="description-box">';
        foreach ($textCalendar as $calendar) {
            $calendarCourseHTML .= ' <li class="description-title"><h4 class="title">' . $course['name'] . '</h4>';
            $calendarCourseHTML .= '<div class="description-content">' . $calendar['content'] . '</div>';
            $calendarCourseHTML .= '</li>';
        }
        $calendarCourseHTML .= '</ul>';

        $sessionCategoryId = !empty($session['session_category_id']) ? $session['session_category_id'] : 0;
        if($sessionCategoryId != 5){
            $ArrayDescription = self::getDescriptionCourse($sessionId, $courseId);
            $ArrayDescription = array_filter($ArrayDescription, function($item) {
                return $item['description_type'] != '8';
            });
            $ArrayDescription = array_values($ArrayDescription);
        } else {
            $ArrayDescription = self::getDescriptionCourse($sessionId, $courseId, 8,'Desc');
        }

        $descriptionHTML = '<ul class="description-box">';
        foreach ($ArrayDescription as $description) {
            $descriptionHTML.= ' <li class="description-title"><h4 class="title">'.$description['title'].'</h4>';
            $descriptionHTML.= '<div class="description-content">'.$description['content'].'</div>';
            $descriptionHTML.= '</li>';
        }
        $descriptionHTML .= '</ul>';

        foreach ($tools as &$tool) {
            if (isset($tool['image'])) {
                $tool['label'] = pathinfo($tool['image'], PATHINFO_FILENAME); // elimina la extensión .gif
            } else {
                $tool['label'] = null;
            }
        }
        unset($tool);

        $tmpTools = [];
        $descriptionVisibility = false;
        foreach ($tools as &$tool) {

            if($tool['image'] === 'info.gif') {
                $descriptionVisibility = true;
            }

            $link = api_get_path(WEB_CODE_PATH).$tool['link'].'?&'.$cidReq;
            if($tool['category'] == 'plugin'){
                $link = api_get_path(WEB_PLUGIN_PATH).$tool['link'].'?&'.$cidReq;
            }
            $toolName = Security::remove_XSS(stripslashes(strip_tags($tool['name'])));
            $toolName = api_underscore_to_camel_case($toolName);

            if (isset($tool['category']) && 'plugin' !== $tool['category'] &&
                isset($GLOBALS['Tool'.$toolName])
            ) {
                $toolName = get_lang('Tool'.$toolName);
            }
            $newDocumentsLinks = api_get_path(WEB_PATH).'documents';
            $tmpTools[] = [
                'iid' => $tool['iid'],
                'id' => $tool['id'],
                'c_id' => $tool['c_id'],
                'name' => $toolName,
                'label' => $tool['label'],
                'icon' => self::get_svg_icon($tool['label'], self::get_lang('SupplementaryMaterial'), 64),
                'link' => ($tool['label'] === 'folder_document') ? $newDocumentsLinks : $link,
            ];
        }

        //$pdfURL = $this->getSessionTabURL($session['reference_session']);

        $toolsHome = [];
        if($descriptionVisibility){
            $toolsHome = [
                [
                    'iid' => 1,
                    'id' => 1,
                    'c_id' => $courseId,
                    'name' => self::get_lang('ToolCalendar'),
                    'label' => 'tool_calendar',
                    'icon' => self::get_svg_icon('tool_calendar', self::get_lang('ToolCalendar'), 64),
                    'link' => '#',
                    'data' => '<div id="data_tool_calendar" class="d-none">'.$calendarCourseHTML.'</div>',
                ],
                [
                    'iid' => 2,
                    'id' => 2,
                    'c_id' => $courseId,
                    'name' => self::get_lang('SeeFile'),
                    'label' => 'tool_chip',
                    'icon' => self::get_svg_icon('tool_chip', self::get_lang('SeeFile'), 64),
                    'link' => '#',
                    'data' => '<div id="data_tool_description" class="d-none">'.$descriptionHTML.'</div>',
                ]
            ];
        }


        $results = [
            'home' => $toolsHome,
            'scorm' => [],
            'tools' => []
        ];

        foreach ($tmpTools as $tool) {
            if (!isset($tool['label'])) {
                continue;
            }

            switch ($tool['label']) {
                case 'scormbuilder':
                    $results['scorm'][] = $tool;
                    break;

                case 'folder_document':
                    $tool['link'] = api_get_path(WEB_PATH).'documents?'.$cidReq;
                    $results['home'][] = $tool;
                    break;

                case 'quiz':
                    $tool['link'] = api_get_path(WEB_PATH).'course/quizzes?'.$cidReq;
                    $tool['icon'] = self::get_svg_icon('quiz', self::get_lang('QuizzesTitle'), 64);
                    $results['tools'][] = $tool;
                    break;

                case 'info':
                case 'tracking':
                    // No hacer nada, se excluye
                    break;

                default:
                    $results['tools'][] = $tool;
                    break;
            }
        }

        return $results;

    }

    public static function generateQRImage($text)
    {

        if (!empty($text) ) {
            $qrCode = new QrCode($text);
            $qrCode->setSize(120);
            $qrCode->setMargin(5);
            $qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::MEDIUM());
            $qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
            $qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
            $qrCode->setValidateResult(false);
            $image = $qrCode->writeString();
            $imageQR=base64_encode($image);

            return $imageQR;
        }

        return false;
    }

    public function getHeaderTemplate(): string
    {
        $this->setCurrentSection('dashboard');
        $this->setSidebar('dashboard');
        return $this->fetch('layout/header.tpl');
    }

    public function getFooterTemplate(): string
    {
        $this->setCurrentSection('dashboard');
        $this->setSidebar('dashboard');
        return $this->fetch('layout/footer.tpl');
    }

    public  function getCountriesData(): array
    {
        require_once __DIR__.'/src/countries_data.php';

        // Obtener todos los países

        return getCountriesData();
    }
    public function registerCountryUser($idUser, $idCountry): void
    {
        $userTable = Database::get_main_table(
            TABLE_MAIN_USER
        );
        Database::update(
            $userTable,
            ['country' => $idCountry],
            ['id = ?' => (int)$idUser]
        );
    }

    /**
     * Block access if a module is disabled in system settings.
     * Redirects to dashboard. All modules are active by default.
     */
    public function requireModule(string $moduleKey): void
    {
        if ($this->getSchoolSetting('module_' . $moduleKey) === '0') {
            $dashboardUrl = api_get_path(WEB_PATH) . 'dashboard';
            header('Location: ' . $dashboardUrl);
            exit;
        }
    }

    public function requireLogin()
    {
        if (!api_get_user_id()) {
            $currentUrl = $_SERVER['REQUEST_URI'];
            $_SESSION['school_plugin_redirect'] = $currentUrl;

            $loginUrl = api_get_path(WEB_PATH) . 'login';

            echo '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="refresh" content="0;url=' . htmlspecialchars($loginUrl) . '">
            <script type="text/javascript">
                if (window.top !== window.self) {
                    window.top.location.href = "' . htmlspecialchars($loginUrl) . '";
                } else {
                    window.location.href = "' . htmlspecialchars($loginUrl) . '";
                }
            </script>
        </head>
        <body>
            <p>Sesión expirada. Redirigiendo...</p>
        </body>
        </html>';
            exit;
        }
        return true;
    }

    /**
     * Procesa la redirección después del login
     * Llamar esto después de un login exitoso
     */
    public function handleLoginRedirect()
    {
        if (!empty($_SESSION['school_plugin_redirect'])) {
            $redirectUrl = $_SESSION['school_plugin_redirect'];
            unset($_SESSION['school_plugin_redirect']);
            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    // ==================== ATTENDANCE METHODS ====================

    /**
     * Get all attendance schedules.
     */
    public function getSchedules(bool $activeOnly = false): array
    {
        $table      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $levelTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);
        $gradeTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $where = $activeOnly ? "WHERE s.active = 1" : "";
        $sql = "SELECT s.*,
                       l.name AS level_name,
                       g.name AS grade_name
                FROM $table s
                LEFT JOIN $levelTable l ON l.id = s.level_id
                LEFT JOIN $gradeTable g ON g.id = s.grade_id
                $where
                ORDER BY s.entry_time ASC";
        $result = Database::query($sql);
        $schedules = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $schedules[] = $row;
        }
        return $schedules;
    }

    /**
     * Save or update an attendance schedule.
     */
    public function saveSchedule(array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);

        $validRoles = ['all', 'teacher', 'student', 'parent', 'secretary', 'auxiliary'];
        $appliesTo = 'all';
        if (!empty($data['applies_to'])) {
            if (is_array($data['applies_to'])) {
                $roles = array_intersect($data['applies_to'], $validRoles);
                $appliesTo = !empty($roles) ? implode(',', $roles) : 'all';
            } else {
                $roles = array_intersect(explode(',', $data['applies_to']), $validRoles);
                $appliesTo = !empty($roles) ? implode(',', $roles) : 'all';
            }
        }

        // level_id and grade_id only relevant when applies_to includes 'student'
        $roles = explode(',', $appliesTo);
        $hasStudent = in_array('student', $roles) || in_array('all', $roles);
        $levelId = ($hasStudent && !empty($data['level_id'])) ? (int) $data['level_id'] : null;
        $gradeId = ($levelId && !empty($data['grade_id'])) ? (int) $data['grade_id'] : null;

        // days: CSV of weekdays (1=Mon..5=Fri); '0' means every day (backward compatible)
        $days = array_values(array_intersect(
            array_map('strval', (array) ($data['days'] ?? ['0'])),
            ['0', '1', '2', '3', '4', '5']
        ));
        if (empty($days) || in_array('0', $days, true)) {
            $days = ['0'];
        }
        $daysCsv = implode(',', $days);

        // exit_time is informational (no check-out); accept HH:MM or HH:MM:SS only
        $exitTime = null;
        if (!empty($data['exit_time']) && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $data['exit_time'])) {
            $exitTime = $data['exit_time'];
        }

        $params = [
            'name'       => Database::escape_string($data['name']),
            'entry_time' => Database::escape_string($data['entry_time']),
            'late_time'  => Database::escape_string($data['late_time']),
            'exit_time'  => $exitTime,
            'days'       => $daysCsv,
            'applies_to' => Database::escape_string($appliesTo),
            'level_id'   => $levelId,
            'grade_id'   => $gradeId,
            'active'     => isset($data['active']) ? (int) $data['active'] : 1,
        ];

        if (!empty($data['id'])) {
            $id = (int) $data['id'];
            Database::update($table, $params, ['id = ?' => $id]);
        } else {
            $params['created_at'] = api_get_utc_datetime();
            Database::insert($table, $params);
        }
        return true;
    }

    /**
     * Delete an attendance schedule.
     */
    public function deleteSchedule(int $id): bool
    {
        $table     = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $userTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER);
        Database::delete($table,     ['id = ?' => $id]);
        Database::delete($userTable, ['schedule_id = ?' => $id]);
        return true;
    }

    /**
     * Expand a schedule 'days' CSV to an array of weekday numbers.
     * '0' (every day) expands to Mon..Fri [1,2,3,4,5].
     */
    private function expandScheduleDays(?string $days): array
    {
        $days = trim((string) $days);
        if ($days === '' || $days === '0') {
            return [1, 2, 3, 4, 5];
        }
        return array_values(array_filter(array_map('intval', explode(',', $days)), function ($d) {
            return $d >= 1 && $d <= 7;
        }));
    }

    /**
     * Assign a custom schedule to a specific user. A user may have several shifts
     * (one per weekday). Returns an array describing the outcome.
     * If the new shift overlaps an existing one on any weekday and $force is false,
     * returns a 'day_conflict' result instead of assigning.
     */
    public function assignUserSchedule(int $userId, int $scheduleId, bool $force = false): array
    {
        $table    = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER);
        $schedTbl = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $userId   = (int) $userId;
        $scheduleId = (int) $scheduleId;

        // Already assigned? No-op success.
        $existing = Database::fetch_array(
            Database::query("SELECT id FROM $table WHERE user_id = $userId AND schedule_id = $scheduleId LIMIT 1"),
            'ASSOC'
        );
        if ($existing) {
            return ['success' => true, 'message' => 'already_assigned'];
        }

        // Day-overlap check against the user's other shifts (unless forced).
        if (!$force) {
            $newSched = Database::fetch_array(
                Database::query("SELECT name, days FROM $schedTbl WHERE id = $scheduleId LIMIT 1"),
                'ASSOC'
            );
            $newDays = $this->expandScheduleDays($newSched['days'] ?? '0');

            $others = Database::query(
                "SELECT s.name, s.days
                 FROM $table su
                 INNER JOIN $schedTbl s ON s.id = su.schedule_id
                 WHERE su.user_id = $userId"
            );
            while ($other = Database::fetch_array($others, 'ASSOC')) {
                $overlap = array_intersect($newDays, $this->expandScheduleDays($other['days'] ?? '0'));
                if (!empty($overlap)) {
                    return [
                        'success'       => false,
                        'code'          => 'day_conflict',
                        'conflict_with' => $other['name'],
                    ];
                }
            }
        }

        Database::insert($table, [
            'user_id'     => $userId,
            'schedule_id' => $scheduleId,
            'created_at'  => api_get_utc_datetime(),
        ]);
        return ['success' => true];
    }

    /**
     * Remove a schedule assignment for a user.
     * With $scheduleId > 0 only that pairing is removed; with 0 all are removed.
     */
    public function removeUserSchedule(int $userId, int $scheduleId = 0): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER);
        if ($scheduleId > 0) {
            Database::delete($table, ['user_id = ? AND schedule_id = ?' => [$userId, $scheduleId]]);
        } else {
            Database::delete($table, ['user_id = ?' => $userId]);
        }
        return true;
    }

    /**
     * Get all users assigned to a specific schedule.
     */
    public function getScheduleUserAssignments(int $scheduleId): array
    {
        $table     = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);
        $sql = "SELECT u.id, u.firstname, u.lastname, u.username, u.status, su.created_at
                FROM $table su
                INNER JOIN $userTable u ON u.id = su.user_id
                WHERE su.schedule_id = $scheduleId
                ORDER BY u.lastname ASC, u.firstname ASC";
        $result = Database::query($sql);
        $users = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $users[] = $row;
        }
        return $users;
    }

    /**
     * Search users by name or username for schedule assignment.
     */
    public function searchUsersForScheduleAssignment(string $query): array
    {
        $userTable  = Database::get_main_table(TABLE_MAIN_USER);
        $adminTable = Database::get_main_table(TABLE_MAIN_ADMIN);
        $q = '%' . Database::escape_string(trim($query)) . '%';
        $sql = "SELECT u.id, u.firstname, u.lastname, u.username, u.status,
                       CASE WHEN a.user_id IS NOT NULL THEN 1 ELSE 0 END as is_admin
                FROM $userTable u
                LEFT JOIN $adminTable a ON u.id = a.user_id
                WHERE u.active = 1
                  AND (u.firstname LIKE '$q' OR u.lastname LIKE '$q' OR u.username LIKE '$q'
                       OR CONCAT(u.firstname,' ',u.lastname) LIKE '$q'
                       OR CONCAT(u.lastname,' ',u.firstname) LIKE '$q')
                ORDER BY u.lastname ASC, u.firstname ASC
                LIMIT 20";
        $result = Database::query($sql);
        $users = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $users[] = $row;
        }
        return $users;
    }

    /**
     * Whether a schedule applies on the weekday of the given date.
     * '0' or empty 'days' means every day.
     */
    public function scheduleAppliesToDay(array $schedule, string $date): bool
    {
        $days = trim((string) ($schedule['days'] ?? '0'));
        if ($days === '' || $days === '0') {
            return true;
        }
        $dow = (int) date('N', strtotime($date)); // 1=Mon..7=Sun
        return in_array((string) $dow, array_map('trim', explode(',', $days)), true);
    }

    /**
     * Get the applicable schedule for a user on a given date.
     * For students: priority = grade-specific > level-specific > role-only > all.
     * For staff roles: matches by applies_to role or 'all'.
     * Only schedules whose 'days' include the given weekday are considered
     * ('0' = every day). If $ignoreDays is true, the weekday filter is skipped.
     *
     * @param string|null $date  Y-m-d; defaults to today.
     * @param bool $ignoreDays   When true, ignore the weekday of the schedule.
     */
    public function getApplicableSchedule(int $userId, ?string $date = null, bool $ignoreDays = false): ?array
    {
        $table      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $userTable  = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE_USER);
        $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable   = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $yearTable  = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);

        $date = $date ?: date('Y-m-d');
        $dow  = (int) date('N', strtotime($date)); // 1=Mon..7=Sun
        // Weekday filter reused across role/level/grade queries.
        $dayFilter = $ignoreDays ? '' : " AND (days = '0' OR FIND_IN_SET('$dow', days))";

        // Priority 0: user-specific custom shifts. A user may have several; pick the
        // one that applies today. If the user has shifts but none applies today, they
        // are off today (return null) — personal shifts define the whole week.
        $uid = (int) $userId;
        $customRes = Database::query(
            "SELECT s.* FROM $userTable su
             INNER JOIN $table s ON s.id = su.schedule_id AND s.active = 1
             WHERE su.user_id = $uid
             ORDER BY s.entry_time ASC"
        );
        $customShifts = [];
        while ($row = Database::fetch_array($customRes, 'ASSOC')) {
            $customShifts[] = $row;
        }
        if (!empty($customShifts)) {
            if ($ignoreDays) {
                return $customShifts[0];
            }
            foreach ($customShifts as $shift) {
                if ($this->scheduleAppliesToDay($shift, $date)) {
                    return $shift;
                }
            }
            return null;
        }

        $user = api_get_user_info($userId);
        $userRole = 'student';
        if ($user) {
            if ($user['status'] == COURSEMANAGER || api_is_platform_admin_by_id($userId)) {
                $userRole = 'teacher';
            } elseif ($user['status'] == SCHOOL_SECRETARY) {
                $userRole = 'secretary';
            } elseif ($user['status'] == SCHOOL_AUXILIARY) {
                $userRole = 'auxiliary';
            } elseif ($user['status'] == SCHOOL_DIRECTOR) {
                $userRole = 'director';
            } elseif (in_array($user['status'], [SCHOOL_PARENT, SCHOOL_GUARDIAN])) {
                $userRole = 'parent';
            } elseif ($user['status'] == DRH) {
                $userRole = 'teacher';
            }
        }

        // For students, try level/grade-specific schedules first
        if ($userRole === 'student') {
            $uid = (int) $userId;
            $enrollment = Database::fetch_array(
                Database::query(
                    "SELECT m.grade_id, g.level_id
                     FROM $matTable m
                     INNER JOIN $fichaTable f ON f.id = m.ficha_id
                     INNER JOIN $gradeTable g ON g.id = m.grade_id
                     INNER JOIN $yearTable y ON y.id = m.academic_year_id AND y.active = 1
                     WHERE f.user_id = $uid AND m.estado = 'ACTIVO'
                     LIMIT 1"
                ),
                'ASSOC'
            );

            if ($enrollment) {
                $levelId = (int) $enrollment['level_id'];
                $gradeId = (int) $enrollment['grade_id'];

                // 1) Exact grade match
                $sql = "SELECT * FROM $table
                        WHERE active = 1
                          AND level_id = $levelId AND grade_id = $gradeId
                          AND (FIND_IN_SET('student', applies_to) OR applies_to = 'all')
                          $dayFilter
                        ORDER BY entry_time ASC LIMIT 1";
                $row = Database::fetch_array(Database::query($sql), 'ASSOC');
                if ($row) return $row;

                // 2) Level match, no grade restriction
                $sql = "SELECT * FROM $table
                        WHERE active = 1
                          AND level_id = $levelId AND grade_id IS NULL
                          AND (FIND_IN_SET('student', applies_to) OR applies_to = 'all')
                          $dayFilter
                        ORDER BY entry_time ASC LIMIT 1";
                $row = Database::fetch_array(Database::query($sql), 'ASSOC');
                if ($row) return $row;
            }

            // 3) Student role, no level restriction
            $sql = "SELECT * FROM $table
                    WHERE active = 1 AND level_id IS NULL AND grade_id IS NULL
                      AND (FIND_IN_SET('student', applies_to) OR applies_to = 'all')
                      $dayFilter
                    ORDER BY entry_time ASC LIMIT 1";
            $row = Database::fetch_array(Database::query($sql), 'ASSOC');
            if ($row) return $row;
        }

        // Staff roles or fallback: match by role or 'all'
        $safeRole = Database::escape_string($userRole);
        $sql = "SELECT * FROM $table
                WHERE active = 1 AND level_id IS NULL AND grade_id IS NULL
                  AND (applies_to = 'all' OR FIND_IN_SET('$safeRole', applies_to))
                  $dayFilter
                ORDER BY entry_time ASC LIMIT 1";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');
        return $row ?: null;
    }

    /**
     * Calculate attendance status based on check-in time and schedule.
     */
    public function calculateAttendanceStatus(string $checkInTime, ?int $scheduleId): string
    {
        if (!$scheduleId) {
            return 'on_time';
        }

        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $sql = "SELECT * FROM $table WHERE id = $scheduleId LIMIT 1";
        $result = Database::query($sql);
        $schedule = Database::fetch_array($result, 'ASSOC');

        if (!$schedule) {
            return 'on_time';
        }

        // Convert UTC check-in time to local time for comparison
        // Schedule times are stored as local "wall clock" times
        $localCheckIn = api_get_local_time($checkInTime);
        $checkTime = strtotime(date('H:i:s', strtotime($localCheckIn)));
        $lateTime = strtotime($schedule['late_time']);

        if ($checkTime > $lateTime) {
            return 'late';
        }

        return 'on_time';
    }

    /**
     * Mark attendance for a user.
     */
    public function markAttendance(
        int $userId,
        string $method = 'manual',
        ?int $registeredBy = null,
        ?string $notes = null,
        ?string $forcedStatus = null,
        ?string $checkInTime = null
    ): array {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $today = date('Y-m-d');
        $now = api_get_utc_datetime();

        // Resolve custom check-in UTC datetime from local HH:MM if provided
        $customCheckIn = null;
        if ($checkInTime && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $checkInTime)) {
            $localDatetime = $today . ' ' . $checkInTime . (strlen($checkInTime) === 5 ? ':00' : '');
            $customCheckIn = api_get_utc_datetime($localDatetime);
        }

        // Check if already registered today
        $existingSQL = "SELECT id, status FROM $table WHERE user_id = $userId AND date = '$today' LIMIT 1";
        $existingResult = Database::query($existingSQL);
        $existing = Database::fetch_array($existingResult, 'ASSOC');

        if ($existing) {
            // If manual and forcing a different status (or same status with new time), update
            if ($method === 'manual' && $forcedStatus) {
                $updateData = [
                    'status'        => $forcedStatus,
                    'registered_by' => $registeredBy,
                    'notes'         => $notes ? Database::escape_string($notes) : null,
                ];
                if ($forcedStatus !== 'absent') {
                    $updateData['check_in'] = $customCheckIn ?? $now;
                }
                Database::update($table, $updateData, ['id = ?' => (int) $existing['id']]);
                return [
                    'success' => true,
                    'message' => 'AttendanceUpdated',
                    'status'  => $forcedStatus,
                    'id'      => (int) $existing['id'],
                ];
            }

            // If QR scan and the existing record is 'absent' (auto-marked by cron),
            // update it to the calculated on_time/late status.
            if ($method === 'qr' && $existing['status'] === 'absent') {
                $schedule   = $this->getApplicableSchedule($userId);
                $scheduleId = $schedule ? (int) $schedule['id'] : null;
                $newStatus  = $this->calculateAttendanceStatus($now, $scheduleId);
                Database::update(
                    $table,
                    [
                        'status'        => $newStatus,
                        'check_in'      => $now,
                        'method'        => 'qr',
                        'schedule_id'   => $scheduleId,
                        'registered_by' => null,
                        'notes'         => null,
                    ],
                    ['id = ?' => (int) $existing['id']]
                );
                return [
                    'success' => true,
                    'message' => 'AttendanceUpdated',
                    'status'  => $newStatus,
                    'id'      => (int) $existing['id'],
                ];
            }

            return [
                'success' => false,
                'message' => 'AttendanceAlreadyRegistered',
                'status' => $existing['status'],
            ];
        }

        $schedule = $this->getApplicableSchedule($userId);
        $scheduleId = $schedule ? (int) $schedule['id'] : null;

        // Use forced status for manual registration, auto-calculate for QR
        if ($forcedStatus && in_array($forcedStatus, ['on_time', 'late', 'absent'])) {
            $status = $forcedStatus;
        } else {
            $status = $this->calculateAttendanceStatus($now, $scheduleId);
        }

        if ($status === 'absent') {
            $checkIn = $today . ' 00:00:00';
        } else {
            $checkIn = $customCheckIn ?? $now;
        }

        $params = [
            'user_id'       => $userId,
            'schedule_id'   => $scheduleId,
            'check_in'      => $checkIn,
            'status'        => $status,
            'method'        => $method,
            'registered_by' => $registeredBy,
            'date'          => $today,
            'notes'         => $notes ? Database::escape_string($notes) : null,
            'created_at'    => $now,
        ];

        $id = Database::insert($table, $params);

        if ($id) {
            return [
                'success' => true,
                'message' => 'AttendanceRegistered',
                'status' => $status,
                'id' => $id,
            ];
        }

        return ['success' => false, 'message' => 'AttendanceError'];
    }

    /**
     * Mark a user as absent for a given date.
     */
    public function markAbsent(int $userId, ?string $date = null): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $date = $date ?: date('Y-m-d');
        $now = api_get_utc_datetime();

        // Check existing
        $sql = "SELECT id FROM $table WHERE user_id = $userId AND date = '$date' LIMIT 1";
        $result = Database::query($sql);
        $existing = Database::fetch_array($result, 'ASSOC');

        if ($existing) {
            Database::update(
                $table,
                ['status' => 'absent', 'notes' => 'Marcado como ausente'],
                ['id = ?' => (int) $existing['id']]
            );
            return ['success' => true, 'message' => 'MarkedAsAbsent'];
        }

        $params = [
            'user_id' => $userId,
            'schedule_id' => null,
            'check_in' => $date . ' 00:00:00',
            'status' => 'absent',
            'method' => 'manual',
            'registered_by' => api_get_user_id(),
            'date' => $date,
            'notes' => 'Marcado como ausente',
            'created_at' => $now,
        ];

        Database::insert($table, $params);
        return ['success' => true, 'message' => 'MarkedAsAbsent'];
    }

    /**
     * Get attendance records for a specific date.
     */
    public function getAttendanceByDate(string $date): array
    {
        $logTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $sql = "SELECT al.*, u.firstname, u.lastname, u.username, u.status as user_status
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                WHERE al.date = '".Database::escape_string($date)."'
                ORDER BY al.check_in ASC";
        $result = Database::query($sql);
        $records = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $records[] = $row;
        }
        return $records;
    }

    /**
     * Get attendance history for a specific user.
     */
    public function getAttendanceByUser(int $userId, ?string $startDate = null, ?string $endDate = null): array
    {
        $logTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);

        $where = "WHERE al.user_id = $userId";
        if ($startDate) {
            $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        }
        if ($endDate) {
            $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        }

        $sql = "SELECT al.*, s.name as schedule_name
                FROM $logTable al
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $where
                ORDER BY al.date DESC";
        $result = Database::query($sql);
        $records = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $records[] = $row;
        }
        return $records;
    }

    /**
     * Get login/connection stats for a user: total count and last login date.
     */
    public function getUserLoginStats(int $userId): array
    {
        $loginTable = Database::get_main_table(TABLE_STATISTIC_TRACK_E_LOGIN);
        $sql = "SELECT COUNT(*) as total, MAX(login_date) as last_login
                FROM $loginTable
                WHERE login_user_id = $userId";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');
        return [
            'total'      => (int) ($row['total'] ?? 0),
            'last_login' => $row['last_login'] ?? null,
        ];
    }

    /**
     * Get monthly attendance summary for a user grouped by day.
     * Returns array of ['date' => ..., 'status' => ...] for the given month.
     */
    public function getMonthlyAttendanceSummary(int $userId, string $yearMonth): array
    {
        $logTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $startDate = $yearMonth . '-01';
        $endDate   = date('Y-m-t', strtotime($startDate));
        $sql = "SELECT date, status
                FROM $logTable
                WHERE user_id = $userId
                  AND date >= '$startDate'
                  AND date <= '$endDate'
                ORDER BY date ASC";
        $result = Database::query($sql);
        $records = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $records[] = $row;
        }
        return $records;
    }

    /**
     * Build SQL WHERE clause fragment to filter by user type/role.
     */
    private function getUserTypeFilter(?string $userType): string
    {
        if (empty($userType)) {
            return '';
        }
        $filterMap = [
            'staff' => " AND (u.status IN (".COURSEMANAGER.", ".DRH.", ".SCHOOL_SECRETARY.", ".SCHOOL_AUXILIARY.", ".SCHOOL_DIRECTOR."))",
            'students' => " AND u.status = ".STUDENT,
            'teacher' => " AND u.status = ".COURSEMANAGER,
            'secretary' => " AND u.status = ".SCHOOL_SECRETARY,
            'auxiliary' => " AND u.status = ".SCHOOL_AUXILIARY,
            'director' => " AND u.status = ".SCHOOL_DIRECTOR,
            'parent' => " AND u.status = ".SCHOOL_PARENT,
            'guardian' => " AND u.status = ".SCHOOL_GUARDIAN,
        ];
        return isset($filterMap[$userType]) ? $filterMap[$userType] : '';
    }

    /**
     * Build extra JOINs and WHERE fragments for student academic filters.
     * Returns ['joins' => string, 'where' => string]
     */
    private function getStudentAcademicFilter(int $levelId, int $gradeId, int $sectionId, int $activeYearId = 0): array
    {
        if (!$levelId && !$gradeId && !$sectionId) {
            return ['joins' => '', 'where' => ''];
        }
        $fichaTable   = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);

        if (!$activeYearId) {
            $yr = Database::fetch_array(
                Database::query("SELECT id FROM $yearTable WHERE active = 1 LIMIT 1"), 'ASSOC'
            );
            $activeYearId = $yr ? (int) $yr['id'] : 0;
        }

        $joins  = " INNER JOIN $fichaTable sf ON sf.user_id = u.id";
        $joins .= " INNER JOIN $matTable sm ON sm.ficha_id = sf.id AND sm.estado = 'ACTIVO'";
        if ($activeYearId) $joins .= " AND sm.academic_year_id = $activeYearId";
        if ($gradeId || $levelId) {
            $joins .= " INNER JOIN $gradeTable sg ON sg.id = sm.grade_id";
        }

        $where = '';
        if ($levelId)   $where .= " AND sg.level_id = $levelId";
        if ($gradeId)   $where .= " AND sm.grade_id = $gradeId";
        if ($sectionId) $where .= " AND sm.section_id = $sectionId";

        return ['joins' => $joins, 'where' => $where];
    }

    /**
     * Build LEFT JOINs to always retrieve nivel/grado/sección labels for students,
     * regardless of whether academic filters are applied.
     */
    private function getStudentAcademicDisplayJoins(int $levelId = 0, int $gradeId = 0): string
    {
        $fichaTable   = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);
        $sectionTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_SECTION);
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);

        $yr = Database::fetch_array(
            Database::query("SELECT id FROM $yearTable WHERE active = 1 LIMIT 1"), 'ASSOC'
        );
        $activeYearId = $yr ? (int) $yr['id'] : 0;

        $joins  = " LEFT JOIN $fichaTable sf ON sf.user_id = u.id";
        $joins .= " LEFT JOIN $matTable sm ON sm.ficha_id = sf.id AND sm.estado = 'ACTIVO'";
        if ($activeYearId) {
            $joins .= " AND sm.academic_year_id = $activeYearId";
        }
        $joins .= " LEFT JOIN $gradeTable sg ON sg.id = sm.grade_id";
        $joins .= " LEFT JOIN $levelTable slv ON slv.id = sg.level_id";
        $joins .= " LEFT JOIN $sectionTable ssc ON ssc.id = sm.section_id";

        return $joins;
    }

    /**
     * Get distinct dates that have any attendance log record in a date range.
     */
    private function getActiveDatesInRange(?string $startDate, ?string $endDate): array
    {
        $logTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND date >= '" . Database::escape_string($startDate) . "'";
        if ($endDate)   $where .= " AND date <= '" . Database::escape_string($endDate) . "'";
        $result = Database::query("SELECT DISTINCT date FROM $logTable $where ORDER BY date DESC");
        $dates = [];
        while ($r = Database::fetch_array($result, 'ASSOC')) {
            $dates[] = $r['date'];
        }
        return $dates;
    }

    /**
     * Get all active users matching a user-type filter, with role label and (for students) academic info.
     */
    private function getAllUsersForReport(?string $userType, int $levelId, int $gradeId, int $sectionId): array
    {
        $userTable    = Database::get_main_table(TABLE_MAIN_USER);
        $adminTable   = Database::get_main_table(TABLE_MAIN_ADMIN);
        $fichaTable   = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);
        $sectionTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_SECTION);
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);

        $isStudents  = ($userType === 'students');
        $extraJoins  = '';
        $extraSelect = '';

        if (empty($userType)) {
            $allStatuses = implode(',', [COURSEMANAGER, STUDENT, DRH, SCHOOL_PARENT, SCHOOL_GUARDIAN, SCHOOL_SECRETARY, SCHOOL_AUXILIARY, SCHOOL_DIRECTOR]);
            $where = "WHERE u.active = 1 AND (u.status IN ($allStatuses) OR adm.user_id IS NOT NULL)";
        } else {
            $where = "WHERE u.active = 1" . $this->getUserTypeFilter($userType);
        }

        if ($isStudents) {
            $yr = Database::fetch_array(
                Database::query("SELECT id FROM $yearTable WHERE active = 1 LIMIT 1"), 'ASSOC'
            );
            $activeYearId = $yr ? (int) $yr['id'] : 0;

            $extraJoins  = " LEFT JOIN $fichaTable sf ON sf.user_id = u.id";
            $extraJoins .= " LEFT JOIN $matTable sm ON sm.ficha_id = sf.id AND sm.estado = 'ACTIVO'";
            if ($activeYearId) $extraJoins .= " AND sm.academic_year_id = $activeYearId";
            $extraJoins .= " LEFT JOIN $gradeTable sg ON sg.id = sm.grade_id";
            $extraJoins .= " LEFT JOIN $levelTable slv ON slv.id = sg.level_id";
            $extraJoins .= " LEFT JOIN $sectionTable ssc ON ssc.id = sm.section_id";
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";

            if ($levelId)   $where .= " AND sg.level_id = $levelId";
            if ($gradeId)   $where .= " AND sm.grade_id = $gradeId";
            if ($sectionId) $where .= " AND sm.section_id = $sectionId";
            $where .= " AND sm.id IS NOT NULL";
        }

        $sql = "SELECT DISTINCT u.id, u.firstname, u.lastname, u.username,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH." THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                           ELSE 'Alumno'
                       END as role
                       $extraSelect
                FROM $userTable u
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                $extraJoins
                $where
                ORDER BY u.lastname ASC, u.firstname ASC";

        $result = Database::query($sql);
        $users = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $users[] = $row;
        }
        return $users;
    }

    /**
     * Build synthetic absent rows for users with no log entry on the given active dates.
     */
    private function buildAbsentRows(array $activeDates, array $existingKeys, ?string $userType, int $levelId, int $gradeId, int $sectionId): array
    {
        if (empty($activeDates)) return [];

        $isStudents = ($userType === 'students');
        $users = $this->getAllUsersForReport($userType, $levelId, $gradeId, $sectionId);
        $absent = [];

        foreach ($activeDates as $date) {
            foreach ($users as $user) {
                $key = $date . '|' . $user['id'];
                if (isset($existingKeys[$key])) continue;
                $row = [
                    'id'            => null,
                    'date'          => $date,
                    'user_id'       => $user['id'],
                    'lastname'      => $user['lastname'],
                    'firstname'     => $user['firstname'],
                    'username'      => $user['username'],
                    'role'          => $user['role'],
                    'check_in'      => null,
                    'status'        => 'absent',
                    'method'        => null,
                    'schedule_name' => null,
                    'notes'         => null,
                ];
                if ($isStudents) {
                    $row['nivel_name']   = $user['nivel_name'] ?? null;
                    $row['grado_name']   = $user['grado_name'] ?? null;
                    $row['seccion_name'] = $user['seccion_name'] ?? null;
                }
                $absent[] = $row;
            }
        }
        return $absent;
    }

    /**
     * Get attendance statistics for a date range.
     */
    public function getAttendanceStats(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): array {
        $logTable  = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $extraJoins = '';
        if ($userType === 'students' && ($levelId || $gradeId || $sectionId)) {
            $af = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $extraJoins = $af['joins'];
            $where     .= $af['where'];
        }

        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN al.status = 'on_time' THEN 1 ELSE 0 END) as on_time,
                    SUM(CASE WHEN al.status = 'late'    THEN 1 ELSE 0 END) as late,
                    SUM(CASE WHEN al.status = 'absent'  THEN 1 ELSE 0 END) as absent
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                $extraJoins
                $where";
        $result = Database::query($sql);
        $stats = Database::fetch_array($result, 'ASSOC') ?: ['total' => 0, 'on_time' => 0, 'late' => 0, 'absent' => 0];

        // Add synthetic absents: users with no log entry on active school days
        $activeDates = $this->getActiveDatesInRange($startDate, $endDate);
        if (!empty($activeDates)) {
            $users = $this->getAllUsersForReport($userType, $levelId, $gradeId, $sectionId);
            $totalPossible = count($activeDates) * count($users);
            $missing = $totalPossible - (int) $stats['total'];
            if ($missing > 0) {
                $stats['absent'] += $missing;
                $stats['total']  += $missing;
            }
        }

        return $stats;
    }

    /**
     * Generate a daily QR token for attendance scanning.
     */
    public function generateDailyQRToken(): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_QR);
        $today = date('Y-m-d');
        $userId = api_get_user_id();

        // Check if a valid token already exists for today
        $now = api_get_utc_datetime();
        $sql = "SELECT * FROM $table WHERE date = '$today' AND expires_at > '$now' ORDER BY id DESC LIMIT 1";
        $result = Database::query($sql);
        $existing = Database::fetch_array($result, 'ASSOC');

        if ($existing) {
            $scanUrl = api_get_path(WEB_PATH) . 'attendance/scan?token=' . $existing['token'];
            $qrImage = self::generateQRImage($scanUrl);
            return [
                'token' => $existing['token'],
                'qr_image' => $qrImage,
                'scan_url' => $scanUrl,
                'expires_at' => $existing['expires_at'],
                'is_new' => false,
            ];
        }

        // Generate new token
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d 23:59:59');

        $params = [
            'token' => $token,
            'date' => $today,
            'created_by' => $userId,
            'expires_at' => $expiresAt,
            'created_at' => $now,
        ];
        Database::insert($table, $params);

        $scanUrl = api_get_path(WEB_PATH) . 'attendance/scan?token=' . $token;
        $qrImage = self::generateQRImage($scanUrl);

        return [
            'token' => $token,
            'qr_image' => $qrImage,
            'scan_url' => $scanUrl,
            'expires_at' => $expiresAt,
            'is_new' => true,
        ];
    }

    /**
     * Validate a QR token for attendance.
     */
    public function validateQRToken(string $token): ?array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_QR);
        $token = Database::escape_string($token);
        $now = api_get_utc_datetime();

        $sql = "SELECT * FROM $table WHERE token = '$token' AND expires_at > '$now' LIMIT 1";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');
        return $row ?: null;
    }

    /**
     * Get all platform users for manual attendance (teachers and students).
     */
    public function getUsersForAttendance(?string $type = null): array
    {
        $userTable = Database::get_main_table(TABLE_MAIN_USER);
        $adminTable = Database::get_main_table(TABLE_MAIN_ADMIN);
        $logTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $today = date('Y-m-d');

        // Include teachers (COURSEMANAGER), DRH, students, school roles, and platform admins
        $allStatuses = COURSEMANAGER.", ".STUDENT.", ".DRH.", ".SCHOOL_PARENT.", ".SCHOOL_GUARDIAN.", ".SCHOOL_SECRETARY.", ".SCHOOL_AUXILIARY.", ".SCHOOL_DIRECTOR;
        $staffStatuses = COURSEMANAGER.", ".DRH.", ".SCHOOL_SECRETARY.", ".SCHOOL_AUXILIARY.", ".SCHOOL_DIRECTOR;
        $where = "WHERE u.active = 1 AND (u.status IN ($allStatuses) OR a.user_id IS NOT NULL)";
        if ($type === 'staff') {
            $where = "WHERE u.active = 1 AND (u.status IN ($staffStatuses) OR a.user_id IS NOT NULL)";
        } elseif ($type === 'students') {
            $where = "WHERE u.active = 1 AND u.status = ".STUDENT." AND a.user_id IS NULL";
        }

        $sql = "SELECT u.id, u.firstname, u.lastname, u.username, u.status,
                       CASE WHEN a.user_id IS NOT NULL THEN 1 ELSE 0 END as is_admin,
                       al.id as attendance_id, al.check_in, al.status as attendance_status, al.method
                FROM $userTable u
                LEFT JOIN $adminTable a ON u.id = a.user_id
                LEFT JOIN $logTable al ON u.id = al.user_id AND al.date = '$today'
                $where
                ORDER BY u.lastname ASC, u.firstname ASC";
        $result = Database::query($sql);
        $users = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            if ($row['status'] == COURSEMANAGER) {
                $row['role_label'] = $this->get_lang('RoleTeacher');
                $row['role_type'] = 'teacher';
            } elseif ($row['status'] == SCHOOL_SECRETARY) {
                $row['role_label'] = $this->get_lang('RoleSecretary');
                $row['role_type'] = 'secretary';
            } elseif ($row['status'] == SCHOOL_AUXILIARY) {
                $row['role_label'] = $this->get_lang('RoleAuxiliary');
                $row['role_type'] = 'auxiliary';
            } elseif ($row['status'] == SCHOOL_DIRECTOR) {
                $row['role_label'] = $this->get_lang('RoleDirector');
                $row['role_type'] = 'director';
            } elseif ($row['is_admin'] || $row['status'] == DRH) {
                $row['role_label'] = $this->get_lang('RoleAdmin');
                $row['role_type'] = 'admin';
            } elseif (in_array($row['status'], [SCHOOL_PARENT, SCHOOL_GUARDIAN])) {
                $row['role_label'] = $row['status'] == SCHOOL_PARENT ? $this->get_lang('RoleParent') : $this->get_lang('RoleGuardian');
                $row['role_type'] = 'family';
            } else {
                $row['role_label'] = $this->get_lang('RoleStudent');
                $row['role_type'] = 'students';
            }
            $users[] = $row;
        }
        return $users;
    }

    /**
     * Get students for manual attendance, with ficha DNI and academic nivel/grado/sección.
     */
    public function getStudentsForAttendance(?int $levelId = null, ?int $gradeId = null, ?int $sectionId = null): array
    {
        date_default_timezone_set(api_get_timezone());
        $today = date('Y-m-d');

        $userTable    = Database::get_main_table(TABLE_MAIN_USER);
        $logTable     = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $fichaTable   = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
        $gradeTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);
        $sectionTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_SECTION);

        // Get active academic year
        $activeYear = Database::fetch_array(
            Database::query("SELECT id FROM $yearTable WHERE active = 1 LIMIT 1"),
            'ASSOC'
        );
        if (!$activeYear) return [];
        $activeYearId = (int) $activeYear['id'];

        // Build WHERE filters — applied AFTER all JOINs to avoid "unknown column" errors
        $where = "WHERE u.active = 1 AND u.status = ".STUDENT."
                    AND m.id IS NOT NULL
                    AND m.estado = 'ACTIVO'
                    AND m.academic_year_id = $activeYearId";
        if ($levelId)   $where .= " AND g.level_id = $levelId";
        if ($gradeId)   $where .= " AND m.grade_id = $gradeId";
        if ($sectionId) $where .= " AND m.section_id = $sectionId";

        $sql = "SELECT u.id, u.firstname, u.lastname, u.username, u.official_code,
                       f.dni, f.tipo_documento,
                       m.grade_id, m.section_id,
                       g.name AS grade_name, g.level_id,
                       l.name AS level_name,
                       s.name AS section_name,
                       al.id AS attendance_id, al.check_in, al.status AS attendance_status, al.method
                FROM $userTable u
                LEFT JOIN $fichaTable f ON f.user_id = u.id
                LEFT JOIN $matTable m ON m.ficha_id = f.id AND m.estado = 'ACTIVO' AND m.academic_year_id = $activeYearId
                LEFT JOIN $gradeTable g ON g.id = m.grade_id
                LEFT JOIN $levelTable l ON l.id = g.level_id
                LEFT JOIN $sectionTable s ON s.id = m.section_id
                LEFT JOIN $logTable al ON u.id = al.user_id AND al.date = '$today'
                $where
                ORDER BY l.name ASC, g.name ASC, s.name ASC, u.lastname ASC, u.firstname ASC";

        $result = Database::query($sql);
        $students = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            // DNI display: use dni from ficha, else official_code from Chamilo user
            $row['dni_display'] = !empty($row['dni']) ? $row['dni'] : ($row['official_code'] ?: $row['username']);
            $students[] = $row;
        }
        return $students;
    }

    /**
     * Get distinct levels, grades and sections for students with active matricula.
     */
    public function getAcademicFiltersForAttendance(): array
    {
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable   = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);
        $sectionTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_SECTION);

        $activeYear = Database::fetch_array(
            Database::query("SELECT id FROM $yearTable WHERE active = 1 LIMIT 1"),
            'ASSOC'
        );
        if (!$activeYear) return ['levels' => [], 'grades' => [], 'sections' => []];
        $yearId = (int) $activeYear['id'];

        $levels = [];
        $res = Database::query(
            "SELECT DISTINCT l.id, l.name FROM $levelTable l
             INNER JOIN $gradeTable g ON g.level_id = l.id
             INNER JOIN $matTable m ON m.grade_id = g.id AND m.academic_year_id = $yearId AND m.estado = 'ACTIVO'
             ORDER BY l.name ASC"
        );
        while ($r = Database::fetch_array($res, 'ASSOC')) $levels[] = $r;

        $grades = [];
        $res = Database::query(
            "SELECT DISTINCT g.id, g.name, g.level_id FROM $gradeTable g
             INNER JOIN $matTable m ON m.grade_id = g.id AND m.academic_year_id = $yearId AND m.estado = 'ACTIVO'
             ORDER BY g.name ASC"
        );
        while ($r = Database::fetch_array($res, 'ASSOC')) $grades[] = $r;

        $sections = [];
        $res = Database::query(
            "SELECT DISTINCT s.id, s.name FROM $sectionTable s
             INNER JOIN $matTable m ON m.section_id = s.id AND m.academic_year_id = $yearId AND m.estado = 'ACTIVO'
             ORDER BY s.name ASC"
        );
        while ($r = Database::fetch_array($res, 'ASSOC')) $sections[] = $r;

        return ['levels' => $levels, 'grades' => $grades, 'sections' => $sections];
    }

    /**
     * Check if a date is a non-working day (holiday or vacation).
     */
    public function isNonWorkingDay(string $date): bool
    {
        $this->ensureNonWorkingTable();
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        $d = Database::escape_string($date);
        $result = Database::query("SELECT id FROM $table WHERE '$d' BETWEEN start_date AND end_date LIMIT 1");
        return Database::num_rows($result) > 0;
    }

    /**
     * Generate absent records for all active users on the given date.
     * Only runs on weekdays (Mon–Fri) that are not holidays or vacations.
     * Skips users that already have a record for that date.
     */
    public function generateDailyAbsences(string $date): array
    {
        $this->ensureNonWorkingTable();

        // Only weekdays
        $dow = (int) date('N', strtotime($date)); // 1=Mon ... 7=Sun
        if ($dow >= 6) {
            return ['skipped' => true, 'reason' => 'weekend', 'count' => 0];
        }

        // Check holiday/vacation calendar
        if ($this->isNonWorkingDay($date)) {
            return ['skipped' => true, 'reason' => 'nonworking', 'count' => 0];
        }

        $userTable    = Database::get_main_table(TABLE_MAIN_USER);
        $adminTable   = Database::get_main_table(TABLE_MAIN_ADMIN);
        $logTable     = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $profileTable = Database::get_main_table(self::TABLE_SCHOOL_EXTRA_PROFILE);

        // Map PHP date('N') weekday number to Spanish working_days value
        $dowNames = [1 => 'lunes', 2 => 'martes', 3 => 'miercoles', 4 => 'jueves', 5 => 'viernes'];
        $todayName = $dowNames[$dow] ?? '';

        $allStatuses = COURSEMANAGER.", ".STUDENT.", ".DRH.", ".SCHOOL_PARENT.", ".SCHOOL_GUARDIAN.", ".SCHOOL_SECRETARY.", ".SCHOOL_AUXILIARY.", ".SCHOOL_DIRECTOR;

        $sql = "SELECT DISTINCT u.id, ep.working_days
                FROM $userTable u
                LEFT JOIN $adminTable a ON u.id = a.user_id
                LEFT JOIN $profileTable ep ON u.id = ep.user_id
                WHERE u.active = 1
                  AND (u.status IN ($allStatuses) OR a.user_id IS NOT NULL)";
        $result = Database::query($sql);

        $dateEsc = Database::escape_string($date);
        $now     = api_get_utc_datetime();
        $inserted = 0;
        $skippedExisting = 0;
        $skippedNoShift  = 0;

        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $userId = (int) $row['id'];

            // If the user has working_days configured, skip days not included
            $workingDays = trim($row['working_days'] ?? '');
            if ($workingDays !== '') {
                $days = array_map('trim', explode(',', $workingDays));
                if (!in_array($todayName, $days)) {
                    continue;
                }
            }

            // Per-weekday shifts: if the user's schedule(s) don't apply today,
            // they are off today. Only skip when the user does have a schedule on
            // some other day; users without any schedule keep the old behaviour.
            $scheduleToday = $this->getApplicableSchedule($userId, $date);
            if (!$scheduleToday) {
                $anySchedule = $this->getApplicableSchedule($userId, $date, true);
                if ($anySchedule) {
                    $skippedNoShift++;
                    continue;
                }
            }

            // Skip if already has a record for this date
            $chk = Database::query(
                "SELECT id FROM $logTable WHERE user_id = $userId AND date = '$dateEsc' LIMIT 1"
            );
            if (Database::num_rows($chk) > 0) {
                $skippedExisting++;
                continue;
            }

            Database::insert($logTable, [
                'user_id'       => $userId,
                'schedule_id'   => $scheduleToday['id'] ?? null,
                'check_in'      => $date . ' 00:00:00',
                'status'        => 'absent',
                'method'        => 'manual',
                'registered_by' => null,
                'date'          => $date,
                'notes'         => 'auto_absent',
                'created_at'    => $now,
            ]);
            $inserted++;
        }

        return [
            'skipped'          => false,
            'date'             => $date,
            'inserted'         => $inserted,
            'skipped_existing' => $skippedExisting,
            'skipped_no_shift' => $skippedNoShift,
        ];
    }

    /**
     * Get list of non-working days for a given year (all if year=0).
     */
    public function getNonWorkingDays(int $year = 0): array
    {
        $this->ensureNonWorkingTable();
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        $where = $year ? "WHERE YEAR(start_date) = $year OR YEAR(end_date) = $year" : '';
        $result = Database::query("SELECT * FROM $table $where ORDER BY start_date ASC");
        $rows = [];
        while ($r = Database::fetch_array($result, 'ASSOC')) $rows[] = $r;
        return $rows;
    }

    /**
     * Add a non-working day entry.
     */
    public function addNonWorkingDay(string $type, string $startDate, string $endDate, string $description): int
    {
        $this->ensureNonWorkingTable();
        if (!in_array($type, ['holiday', 'vacation', 'suspension', 'free_day'])) $type = 'holiday';
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        return (int) Database::insert($table, [
            'type'        => $type,
            'start_date'  => Database::escape_string($startDate),
            'end_date'    => Database::escape_string($endDate),
            'description' => Database::escape_string($description),
            'created_at'  => api_get_utc_datetime(),
        ]);
    }

    /**
     * Update a non-working day entry.
     */
    public function updateNonWorkingDay(int $id, string $type, string $startDate, string $endDate, string $description): bool
    {
        $this->ensureNonWorkingTable();
        if (!in_array($type, ['holiday', 'vacation', 'suspension', 'free_day'])) $type = 'holiday';
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        return (bool) Database::update(
            $table,
            [
                'type'        => $type,
                'start_date'  => Database::escape_string($startDate),
                'end_date'    => Database::escape_string($endDate),
                'description' => Database::escape_string($description),
            ],
            ['id = ?' => $id]
        );
    }

    /**
     * Delete a non-working day entry.
     */
    public function deleteNonWorkingDay(int $id): bool
    {
        $this->ensureNonWorkingTable();
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        return (bool) Database::delete($table, ['id = ?' => $id]);
    }

    /**
     * Get full-day days for a classroom (returns array of day ints, e.g. [1,3]).
     */
    public function getFullDays(int $classroomId): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_CLASSROOM_FULLDAY);
        Database::query("CREATE TABLE IF NOT EXISTS $table (
            classroom_id INT NOT NULL PRIMARY KEY,
            full_days    VARCHAR(20) NOT NULL DEFAULT ''
        )");
        $row = Database::fetch_array(
            Database::query("SELECT full_days FROM $table WHERE classroom_id = $classroomId LIMIT 1"),
            'ASSOC'
        );
        if (!$row || $row['full_days'] === '') return [];
        return array_map('intval', explode(',', $row['full_days']));
    }

    /**
     * Toggle a day as full-day for a classroom.
     */
    public function toggleFullDay(int $classroomId, int $day): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_CLASSROOM_FULLDAY);
        Database::query("CREATE TABLE IF NOT EXISTS $table (
            classroom_id INT NOT NULL PRIMARY KEY,
            full_days    VARCHAR(20) NOT NULL DEFAULT ''
        )");
        $current = $this->getFullDays($classroomId);
        if (in_array($day, $current)) {
            $current = array_values(array_diff($current, [$day]));
        } else {
            $current[] = $day;
            sort($current);
        }
        $val = implode(',', $current);
        $valE = Database::escape_string($val);
        Database::query("INSERT INTO $table (classroom_id, full_days) VALUES ($classroomId, '$valE')
                         ON DUPLICATE KEY UPDATE full_days = '$valE'");
        return $current;
    }

    /**
     * Ensure the non-working day table exists (lazy migration).
     */
    private function ensureNonWorkingTable(): void
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_NONWORKING);
        Database::query("CREATE TABLE IF NOT EXISTS $table (
            id INT unsigned NOT NULL auto_increment PRIMARY KEY,
            type ENUM('holiday','vacation','suspension','free_day') NOT NULL DEFAULT 'holiday',
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            description VARCHAR(255) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL,
            INDEX idx_dates (start_date, end_date)
        )");
    }

    /**
     * Get filtered attendance records for display in reports table.
     */
    public function getAttendanceRecords(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0,
        int $limit = 500
    ): array {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $extraJoins  = '';
        $extraSelect = '';
        $isStudentExport = ($userType === 'students');
        if ($isStudentExport) {
            $af = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $where      .= $af['where'];
            $extraJoins  = $this->getStudentAcademicDisplayJoins($levelId, $gradeId);
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";
        }

        $limitSql = $limit > 0 ? "LIMIT $limit" : '';

        $sql = "SELECT al.id, al.date, al.user_id, u.lastname, u.firstname, u.username,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH." THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                           ELSE 'Alumno'
                       END as role,
                       al.check_in, al.status, al.method, s.name as schedule_name, al.notes
                       $extraSelect
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $extraJoins
                $where
                ORDER BY al.date DESC, u.lastname ASC";

        $result       = Database::query($sql);
        $records      = [];
        $existingKeys = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            if (!empty($row['check_in'])) {
                $row['check_in'] = api_get_local_time($row['check_in']);
            }
            $existingKeys[$row['date'] . '|' . $row['user_id']] = true;
            $records[] = $row;
        }

        // Add synthetic absent rows for users with no log entry on active school days
        $activeDates  = $this->getActiveDatesInRange($startDate, $endDate);
        $absentRows   = $this->buildAbsentRows($activeDates, $existingKeys, $userType, $levelId, $gradeId, $sectionId);
        if (!empty($absentRows)) {
            $records = array_merge($records, $absentRows);
            usort($records, function ($a, $b) {
                $d = strcmp($b['date'], $a['date']);
                return $d !== 0 ? $d : strcasecmp($a['lastname'] ?? '', $b['lastname'] ?? '');
            });
        }

        if ($limit > 0 && count($records) > $limit) {
            $records = array_slice($records, 0, $limit);
        }

        return $records;
    }

    /**
     * Export attendance data to CSV.
     */
    public function exportAttendanceCSV(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): void {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $extraJoins  = '';
        $extraSelect = '';
        $isStudentExport = ($userType === 'students');
        if ($isStudentExport) {
            $af = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $where      .= $af['where'];
            $extraJoins  = $this->getStudentAcademicDisplayJoins($levelId, $gradeId);
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";
        }

        $sql = "SELECT al.date, al.user_id, u.lastname, u.firstname, u.username,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH." THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                           ELSE 'Alumno'
                       END as role,
                       al.check_in, al.status, al.method, s.name as schedule_name, al.notes
                       $extraSelect
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $extraJoins
                $where
                ORDER BY al.date DESC, u.lastname ASC";
        $result = Database::query($sql);

        $csvRows      = [];
        $existingKeys = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $existingKeys[$row['date'] . '|' . $row['user_id']] = true;
            $csvRows[] = $row;
        }

        // Add synthetic absent rows
        $activeDates = $this->getActiveDatesInRange($startDate, $endDate);
        $absentRows  = $this->buildAbsentRows($activeDates, $existingKeys, $userType, $levelId, $gradeId, $sectionId);
        if (!empty($absentRows)) {
            $csvRows = array_merge($csvRows, $absentRows);
            usort($csvRows, function ($a, $b) {
                $d = strcmp($b['date'], $a['date']);
                return $d !== 0 ? $d : strcasecmp($a['lastname'] ?? '', $b['lastname'] ?? '');
            });
        }

        $filename = 'asistencia_' . date('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
        $csvHeaders = ['Fecha', 'Apellidos', 'Nombres', 'Usuario', 'Rol', 'Hora Ingreso', 'Estado', 'Metodo', 'Turno', 'Notas'];
        if ($isStudentExport) {
            $csvHeaders = array_merge($csvHeaders, ['Nivel', 'Grado', 'Sección']);
        }
        fputcsv($output, $csvHeaders, ';');

        $statusLabels = ['on_time' => 'Asistio puntualmente', 'late' => 'Asistio con tardanza', 'absent' => 'No asistio'];
        $methodLabels = ['qr' => 'QR', 'manual' => 'Manual'];

        foreach ($csvRows as $row) {
            $checkIn = !empty($row['check_in']) ? date('H:i:s', strtotime(api_get_local_time($row['check_in']))) : '-';
            $line = [
                $row['date'],
                $row['lastname'],
                $row['firstname'],
                $row['username'],
                $row['role'],
                $checkIn,
                $statusLabels[$row['status']] ?? $row['status'],
                ($row['status'] === 'absent') ? '-' : (!empty($row['method']) ? ($methodLabels[$row['method']] ?? $row['method']) : '-'),
                $row['schedule_name'] ?? '-',
                $row['notes'] ?? '',
            ];
            if ($isStudentExport) {
                $line[] = $row['nivel_name']   ?? '-';
                $line[] = $row['grado_name']   ?? '-';
                $line[] = $row['seccion_name'] ?? '-';
            }
            fputcsv($output, $line, ';');
        }
        fclose($output);
        exit;
    }

    /**
     * Export attendance data to XLSX (native ZipArchive, no external library needed).
     */
    public function exportAttendanceExcel(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): void {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $extraJoins  = '';
        $extraSelect = '';
        $isStudentExport = ($userType === 'students');
        if ($isStudentExport) {
            $af = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $where      .= $af['where'];
            $extraJoins  = $this->getStudentAcademicDisplayJoins($levelId, $gradeId);
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";
        }

        $sql = "SELECT al.date, al.user_id, u.lastname, u.firstname, u.username,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH." THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                           ELSE 'Alumno'
                       END as role,
                       al.check_in, al.status, al.method, s.name as schedule_name, al.notes
                       $extraSelect
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $extraJoins
                $where
                ORDER BY al.date DESC, u.lastname ASC";
        $result = Database::query($sql);

        $headers = ['Fecha', 'Apellidos', 'Nombres', 'Usuario', 'Rol', 'Hora Ingreso', 'Estado', 'Metodo', 'Observaciones'];
        if ($isStudentExport) {
            $headers = array_merge($headers, ['Nivel', 'Grado', 'Sección']);
        }

        $statusLabels = ['on_time' => 'Asistio puntualmente', 'late' => 'Asistio con tardanza', 'absent' => 'No asistio'];
        $methodLabels = ['qr' => 'QR', 'manual' => 'Manual'];

        // --- Build rows array ---
        $rawRows      = [];
        $existingKeys = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $existingKeys[$row['date'] . '|' . $row['user_id']] = true;
            $rawRows[] = $row;
        }

        // Add synthetic absent rows
        $activeDates = $this->getActiveDatesInRange($startDate, $endDate);
        $absentRows  = $this->buildAbsentRows($activeDates, $existingKeys, $userType, $levelId, $gradeId, $sectionId);
        if (!empty($absentRows)) {
            $rawRows = array_merge($rawRows, $absentRows);
            usort($rawRows, function ($a, $b) {
                $d = strcmp($b['date'], $a['date']);
                return $d !== 0 ? $d : strcasecmp($a['lastname'] ?? '', $b['lastname'] ?? '');
            });
        }

        $rows = [];
        foreach ($rawRows as $row) {
            $checkIn = !empty($row['check_in']) ? date('H:i:s', strtotime(api_get_local_time($row['check_in']))) : '-';
            $line = [
                $row['date'],
                $row['lastname'],
                $row['firstname'],
                $row['username'],
                $row['role'],
                $checkIn,
                $statusLabels[$row['status']] ?? $row['status'],
                ($row['status'] === 'absent') ? '-' : (!empty($row['method']) ? ($methodLabels[$row['method']] ?? $row['method']) : '-'),
                $row['notes'] ?? '',
            ];
            if ($isStudentExport) {
                $line[] = $row['nivel_name']   ?? '-';
                $line[] = $row['grado_name']   ?? '-';
                $line[] = $row['seccion_name'] ?? '-';
            }
            // status for row coloring (index 6)
            $rows[] = ['data' => $line, 'status' => $row['status']];
        }

        // --- Generate XLSX via ZipArchive ---
        $xlsx = $this->buildXlsx($headers, $rows);

        $filename = 'asistencia_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    /**
     * Export the admin users list (staff/admins, non-students) to XLSX.
     * Applies the same search filter used by the /admin/usuarios listing.
     */
    public function exportAdminUsersExcel(string $search = ''): void
    {
        $userTable  = Database::get_main_table(TABLE_MAIN_USER);
        $adminTable = Database::get_main_table(TABLE_MAIN_ADMIN);
        $extraTable = Database::get_main_table(self::TABLE_SCHOOL_EXTRA_PROFILE);

        $searchCond = '';
        $search     = trim($search);
        if ($search !== '') {
            $s = Database::escape_string($search);
            $searchCond = "AND (u.firstname LIKE '%$s%' OR u.lastname LIKE '%$s%' OR u.username LIKE '%$s%' OR u.email LIKE '%$s%')";
        }

        $nonStudentStatuses = implode(',', [
            COURSEMANAGER, DRH, SCHOOL_SECRETARY, SCHOOL_AUXILIARY,
            SCHOOL_DIRECTOR, SCHOOL_PARENT, SCHOOL_GUARDIAN,
        ]);

        $sql = "SELECT u.user_id, u.firstname, u.lastname, u.username, u.email,
                       u.active, u.status, u.official_code, u.phone,
                       ep.document_type, ep.document_number, ep.birthdate,
                       ep.phone AS extra_phone, ep.address, ep.district, ep.province, ep.region,
                       ep.sexo, ep.nacionalidad, ep.niveles_docente,
                       ep.id AS ficha_id,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrador'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH."           THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT."    THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN."  THEN 'Apoderado'
                           ELSE 'Otro'
                       END AS role_label
                FROM $userTable u
                LEFT JOIN $adminTable adm ON adm.user_id = u.user_id
                LEFT JOIN $extraTable ep  ON ep.user_id  = u.user_id
                WHERE (u.status IN ($nonStudentStatuses) OR adm.user_id IS NOT NULL)
                  $searchCond
                ORDER BY u.lastname, u.firstname";

        $result = Database::query($sql);

        $nivelesLabels = ['inicial' => 'Inicial', 'primaria' => 'Primaria', 'secundaria' => 'Secundaria'];
        $sexoLabels    = ['F' => 'Femenino', 'M' => 'Masculino'];

        $headers = [
            'Apellidos', 'Nombres', 'Usuario', 'Correo', 'Perfil', 'Nivel',
            'Tipo doc.', 'N° documento', 'Fecha nacimiento', 'Sexo', 'Nacionalidad',
            'Teléfono', 'Dirección', 'Distrito', 'Provincia', 'Región',
            'Estado', 'Ficha',
        ];

        $rows = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $niveles = '';
            if ((int) $row['status'] === COURSEMANAGER && !empty($row['niveles_docente'])) {
                $partes  = array_filter(array_map('trim', explode(',', $row['niveles_docente'])));
                $niveles = implode(', ', array_map(fn($v) => $nivelesLabels[$v] ?? ucfirst($v), $partes));
            }

            $rows[] = ['status' => null, 'data' => [
                $row['lastname'] ?? '',
                $row['firstname'] ?? '',
                $row['username'] ?? '',
                $row['email'] ?? '',
                $row['role_label'] ?? '',
                $niveles,
                $row['document_type'] ?? '',
                $row['document_number'] ?: ($row['official_code'] ?? ''),
                (!empty($row['birthdate']) && $row['birthdate'] !== '0000-00-00')
                    ? date('d/m/Y', strtotime($row['birthdate'])) : '',
                $sexoLabels[$row['sexo']] ?? '',
                $row['nacionalidad'] ?? '',
                $row['extra_phone'] ?: ($row['phone'] ?? ''),
                $row['address'] ?? '',
                $row['district'] ?? '',
                $row['province'] ?? '',
                $row['region'] ?? '',
                ((int) $row['active'] === 1) ? 'Activo' : 'Inactivo',
                !empty($row['ficha_id']) ? 'Sí' : 'No',
            ]];
        }

        $xlsx     = $this->buildXlsx($headers, $rows, -1);
        $filename = 'usuarios_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    public function exportAttendanceExcelSimple(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): void {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $isStudents  = ($userType === 'students');
        $extraJoins  = '';
        $extraSelect = '';
        if ($isStudents) {
            $af          = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $where      .= $af['where'];
            $extraJoins  = $this->getStudentAcademicDisplayJoins($levelId, $gradeId);
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";
        }

        $sql = "SELECT al.date, al.user_id, u.lastname, u.firstname, u.username,
                       al.check_in, al.status, al.method, al.notes
                       $extraSelect
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $extraJoins
                $where
                ORDER BY al.date DESC, u.lastname ASC";
        $result = Database::query($sql);

        $headers      = ['Apellidos y Nombres', 'Usuario', 'Fecha', 'Hora de entrada', 'Estado', 'Metodo', 'Observaciones'];
        if ($isStudents) {
            $headers = array_merge($headers, ['Nivel', 'Grado', 'Sección']);
        }
        $statusLabels = ['on_time' => 'Asistio puntualmente', 'late' => 'Asistio con tardanza', 'absent' => 'No asistio'];
        $methodLabels = ['qr' => 'QR', 'manual' => 'Manual'];

        $rawRows      = [];
        $existingKeys = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $existingKeys[$row['date'] . '|' . $row['user_id']] = true;
            $rawRows[] = $row;
        }

        $activeDates = $this->getActiveDatesInRange($startDate, $endDate);
        $absentRows  = $this->buildAbsentRows($activeDates, $existingKeys, $userType, $levelId, $gradeId, $sectionId);
        if (!empty($absentRows)) {
            $rawRows = array_merge($rawRows, $absentRows);
            usort($rawRows, function ($a, $b) {
                $d = strcmp($b['date'], $a['date']);
                return $d !== 0 ? $d : strcasecmp($a['lastname'] ?? '', $b['lastname'] ?? '');
            });
        }

        $rows = [];
        foreach ($rawRows as $row) {
            $checkIn = !empty($row['check_in']) ? date('H:i:s', strtotime(api_get_local_time($row['check_in']))) : '-';
            $line    = [
                trim(($row['lastname'] ?? '') . ', ' . ($row['firstname'] ?? '')),
                $row['username'] ?? '',
                $row['date'],
                $checkIn,
                $statusLabels[$row['status']] ?? $row['status'],
                ($row['status'] === 'absent') ? '-' : (!empty($row['method']) ? ($methodLabels[$row['method']] ?? $row['method']) : '-'),
                $row['notes'] ?? '',
            ];
            if ($isStudents) {
                $line[] = $row['nivel_name']   ?? '-';
                $line[] = $row['grado_name']   ?? '-';
                $line[] = $row['seccion_name'] ?? '-';
            }
            $rows[] = ['data' => $line, 'status' => $row['status']];
        }

        $xlsx     = $this->buildXlsx($headers, $rows, 4);
        $filename = 'asistencia_simple_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    /**
     * Export attendance pivot Excel with same filters as reports page.
     * Rows = users, columns = weekday dates. Same pivot format as classroom export.
     */
    public function exportAttendancePivotExcel(
        ?string $startDate,
        ?string $endDate,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): void {
        $logTable  = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);

        // 1. Get users using existing helper (respects all filters)
        $users = $this->getAllUsersForReport($userType, $levelId, $gradeId, $sectionId);
        if (empty($users)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No hay usuarios para el filtro seleccionado']);
            exit;
        }

        // Enrich students with DNI and email when filtering students
        $isStudents = ($userType === 'students');
        if ($isStudents) {
            $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
            $userTable  = Database::get_main_table(TABLE_MAIN_USER);
            $ids        = implode(',', array_map(fn($u) => (int)$u['id'], $users));
            $enrichSql  = "SELECT u.id,
                                  COALESCE(NULLIF(TRIM(f.apellido_paterno),''), u.lastname)  AS lastname,
                                  COALESCE(NULLIF(TRIM(f.apellido_materno),''), '')           AS lastname2,
                                  COALESCE(NULLIF(TRIM(f.nombres),''), u.firstname)           AS firstname,
                                  COALESCE(NULLIF(TRIM(f.dni),''), u.official_code)           AS dni,
                                  u.email
                           FROM $userTable u
                           LEFT JOIN $fichaTable f ON f.user_id = u.id
                           WHERE u.id IN ($ids)";
            $eRes  = Database::query($enrichSql);
            $extra = [];
            while ($r = Database::fetch_array($eRes, 'ASSOC')) {
                $extra[$r['id']] = $r;
            }
            foreach ($users as &$u) {
                if (isset($extra[$u['id']])) {
                    $u['lastname']  = $extra[$u['id']]['lastname'];
                    $u['firstname'] = $extra[$u['id']]['firstname'];
                    $u['dni']       = $extra[$u['id']]['dni']   ?? '';
                    $u['email']     = $extra[$u['id']]['email'] ?? '';
                }
            }
            unset($u);
        }

        // 2. Generate weekday dates only (Mon–Fri)
        $today = date('Y-m-d');
        $start = $startDate ?: $today;
        $end   = $endDate   ?: $today;
        if ($start > $end) [$start, $end] = [$end, $start];

        $dayAbbr  = [1 => 'L', 2 => 'M', 3 => 'W', 4 => 'J', 5 => 'V'];
        $allDates = [];
        $allDayNames = [];
        $cur  = new DateTime($start);
        $last = new DateTime($end);
        while ($cur <= $last) {
            $dow = (int) $cur->format('N');
            if ($dow <= 5) {
                $allDates[]    = $cur->format('Y-m-d');
                $allDayNames[] = $dayAbbr[$dow];
            }
            $cur->modify('+1 day');
        }

        // 3. Fetch attendance indexed by [user_id][date]
        $ids    = implode(',', array_map(fn($u) => (int)$u['id'], $users));
        $startE = Database::escape_string($start);
        $endE   = Database::escape_string($end);
        $attSql = "SELECT al.user_id, al.date, al.status
                   FROM $logTable al
                   WHERE al.user_id IN ($ids)
                     AND al.date >= '$startE' AND al.date <= '$endE'";
        $attRes = Database::query($attSql);
        $attMap = [];
        while ($r = Database::fetch_array($attRes, 'ASSOC')) {
            $attMap[$r['user_id']][$r['date']] = $r['status'];
        }

        // 4. Build headers and rows
        $statusLabel = ['on_time' => 'P', 'late' => 'T', 'absent' => 'A'];
        $statusStyle = ['on_time' => 2,   'late' => 3,   'absent' => 4];

        if ($isStudents) {
            $fixedHeaders = ['N°', 'Apellidos', 'Nombres', 'DNI', 'Correo'];
        } else {
            $fixedHeaders = ['N°', 'Apellidos', 'Nombres', 'Rol'];
        }
        $dateHeaders = array_map(fn($d) => date('d/m', strtotime($d)), $allDates);
        $headers     = array_merge($fixedHeaders, $dateHeaders);
        $subHeaders  = array_merge(array_fill(0, count($fixedHeaders), ''), $allDayNames);

        $rows = [];
        foreach ($users as $idx => $u) {
            $uid = (int) $u['id'];
            if ($isStudents) {
                $fixedCells  = [(string)($idx+1), $u['lastname'], $u['firstname'], $u['dni'] ?? '', $u['email'] ?? ''];
            } else {
                $fixedCells  = [(string)($idx+1), $u['lastname'], $u['firstname'], $u['role'] ?? ''];
            }
            $fixedStyles = array_fill(0, count($fixedHeaders), 0);

            $dateCells  = [];
            $dateStyles = [];
            foreach ($allDates as $date) {
                $status = $attMap[$uid][$date] ?? 'absent';
                $dateCells[]  = $statusLabel[$status] ?? 'A';
                $dateStyles[] = $statusStyle[$status] ?? 4;
            }

            $rows[] = [
                'data'       => array_merge($fixedCells, $dateCells),
                'cellStyles' => array_merge($fixedStyles, $dateStyles),
            ];
        }

        $xlsx     = $this->buildXlsxPivot($headers, $subHeaders, $rows);
        $filename = 'asistencia_reporte_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    /**
     * Export attendance pivot Excel by classroom: rows = students, columns = dates.
     * Headers: N°, Apellidos, Nombres, DNI, Correo, [date1], [date2], ...
     */
    public function exportAttendanceExcelClassroom(
        ?string $startDate,
        ?string $endDate,
        int $classroomId
    ): void {
        $logTable   = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable  = Database::get_main_table(TABLE_MAIN_USER);
        $csTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_STUDENT);
        $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);

        // 1. Get all students in this classroom ordered by lastname
        $sql = "SELECT cs.user_id,
                       COALESCE(NULLIF(TRIM(f.apellido_paterno),''), u.lastname)  AS lastname,
                       COALESCE(NULLIF(TRIM(f.apellido_materno),''), '')           AS lastname2,
                       COALESCE(NULLIF(TRIM(f.nombres),''), u.firstname)           AS firstname,
                       COALESCE(NULLIF(TRIM(f.dni),''), u.official_code)           AS dni,
                       u.email
                FROM $csTable cs
                INNER JOIN $userTable  u ON u.id      = cs.user_id
                LEFT  JOIN $fichaTable f ON f.user_id = cs.user_id
                WHERE cs.classroom_id = " . (int) $classroomId . "
                ORDER BY lastname ASC, lastname2 ASC, firstname ASC";

        $res = Database::query($sql);
        $students   = [];
        $studentIds = [];
        while ($row = Database::fetch_array($res, 'ASSOC')) {
            $students[]   = $row;
            $studentIds[] = (int) $row['user_id'];
        }

        if (empty($studentIds)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'No hay alumnos en el aula']);
            exit;
        }

        // 2. Generate weekday dates only (Mon–Fri) in the range
        $today = date('Y-m-d');
        $start = $startDate ?: $today;
        $end   = $endDate   ?: $today;
        if ($start > $end) [$start, $end] = [$end, $start];

        $dayAbbr = [1 => 'L', 2 => 'M', 3 => 'W', 4 => 'J', 5 => 'V'];

        $allDates    = [];
        $allDayNames = [];
        $cur  = new DateTime($start);
        $last = new DateTime($end);
        while ($cur <= $last) {
            $dow = (int) $cur->format('N'); // 1=Mon … 7=Sun
            if ($dow <= 5) {
                $allDates[]    = $cur->format('Y-m-d');
                $allDayNames[] = $dayAbbr[$dow];
            }
            $cur->modify('+1 day');
        }

        // 3. Fetch attendance records indexed by [user_id][date]
        $idList  = implode(',', $studentIds);
        $startE  = Database::escape_string($start);
        $endE    = Database::escape_string($end);
        $attSql  = "SELECT al.user_id, al.date, al.status
                    FROM $logTable al
                    WHERE al.user_id IN ($idList)
                      AND al.date >= '$startE' AND al.date <= '$endE'";
        $attRes  = Database::query($attSql);
        $attMap  = [];
        while ($r = Database::fetch_array($attRes, 'ASSOC')) {
            $attMap[$r['user_id']][$r['date']] = $r['status'];
        }

        // 4. Build pivot headers and rows
        // Style indices: 0=normal, 1=header, 2=green(on_time), 3=orange(late), 4=red(absent)
        $statusLabel = ['on_time' => 'P', 'late' => 'T', 'absent' => 'A'];
        $statusStyle = ['on_time' => 2,   'late' => 3,   'absent' => 4];

        $fixedHeaders  = ['N°', 'Apellidos', 'Nombres', 'DNI', 'Correo'];
        $dateHeaders   = array_map(fn($d) => date('d/m', strtotime($d)), $allDates);
        $headers       = array_merge($fixedHeaders, $dateHeaders);
        // Sub-header row: empty for fixed cols, day abbr (L/M/W/J/V) for date cols
        $subHeaders    = array_merge(['', '', '', '', ''], $allDayNames);

        $rows = [];
        foreach ($students as $idx => $s) {
            $uid        = (int) $s['user_id'];
            $fixedCells = [
                (string)($idx + 1),
                $s['lastname'],
                $s['firstname'],
                $s['dni'] ?? '',
                $s['email'] ?? '',
            ];
            $fixedStyles = [0, 0, 0, 0, 0];

            $dateCells  = [];
            $dateStyles = [];
            foreach ($allDates as $date) {
                $status = $attMap[$uid][$date] ?? 'absent';
                $dateCells[]  = $statusLabel[$status] ?? 'A';
                $dateStyles[] = $statusStyle[$status] ?? 4;
            }

            $rows[] = [
                'data'       => array_merge($fixedCells, $dateCells),
                'cellStyles' => array_merge($fixedStyles, $dateStyles),
            ];
        }

        $xlsx     = $this->buildXlsxPivot($headers, $subHeaders, $rows);
        $filename = 'asistencia_aula_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    /**
     * Build pivot XLSX with per-cell style support and optional sub-header row.
     * rows = [['data' => [...], 'cellStyles' => [styleIdx per cell]]]
     */
    private function buildXlsxPivot(array $headers, array $subHeaders, array $rows): string
    {
        $strings  = [];
        $strIndex = [];
        $addStr = function(string $val) use (&$strings, &$strIndex): int {
            if (!isset($strIndex[$val])) {
                $strIndex[$val] = count($strings);
                $strings[] = $val;
            }
            return $strIndex[$val];
        };

        $sheetXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $sheetXml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $sheetXml .= '<sheetData>';

        // Row 1: day-of-week (L/M/W/J/V) — light-blue bold
        $sheetXml .= '<row r="1">';
        foreach ($subHeaders as $ci => $h) {
            if ($h === '') continue;
            $col = $this->xlsxColName($ci) . '1';
            $si  = $addStr((string) $h);
            $sheetXml .= '<c r="' . $col . '" t="s" s="5"><v>' . $si . '</v></c>';
        }
        $sheetXml .= '</row>';

        // Row 2: date headers (dd/mm) — bold dark-blue
        $sheetXml .= '<row r="2">';
        foreach ($headers as $ci => $h) {
            $col = $this->xlsxColName($ci) . '2';
            $si  = $addStr((string) $h);
            $sheetXml .= '<c r="' . $col . '" t="s" s="1"><v>' . $si . '</v></c>';
        }
        $sheetXml .= '</row>';

        // Data rows start at row 3
        foreach ($rows as $ri => $rowInfo) {
            $rn = $ri + 3;
            $sheetXml .= '<row r="' . $rn . '">';
            foreach ($rowInfo['data'] as $ci => $val) {
                $col   = $this->xlsxColName($ci) . $rn;
                $st    = $rowInfo['cellStyles'][$ci] ?? 0;
                $si    = $addStr((string) $val);
                $sheetXml .= '<c r="' . $col . '" t="s" s="' . $st . '"><v>' . $si . '</v></c>';
            }
            $sheetXml .= '</row>';
        }

        // Legend rows (2 blank rows gap, then leyenda)
        $legendStartRow = count($rows) + 6;

        // Title row
        $sheetXml .= '<row r="' . $legendStartRow . '">';
        $sheetXml .= '<c r="A' . $legendStartRow . '" t="s" s="1"><v>' . $addStr('LEYENDA') . '</v></c>';
        $sheetXml .= '</row>';

        $legend = [
            ['P', 2, 'Puntual — asistió a tiempo'],
            ['T', 3, 'Tardanza — asistió con retraso'],
            ['A', 4, 'Ausente — no asistió o sin registro'],
        ];
        foreach ($legend as $li => [$symbol, $style, $desc]) {
            $rn = $legendStartRow + 1 + $li;
            $sheetXml .= '<row r="' . $rn . '">';
            $sheetXml .= '<c r="A' . $rn . '" t="s" s="' . $style . '"><v>' . $addStr($symbol) . '</v></c>';
            $sheetXml .= '<c r="B' . $rn . '" t="s" s="0"><v>' . $addStr($desc) . '</v></c>';
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';

        // Shared strings
        $ssXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $ssXml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($strings) . '" uniqueCount="' . count($strings) . '">';
        foreach ($strings as $s) {
            $ssXml .= '<si><t xml:space="preserve">' . htmlspecialchars($s, ENT_XML1, 'UTF-8') . '</t></si>';
        }
        $ssXml .= '</sst>';

        // Styles: 0=normal, 1=header bold blue, 2=green, 3=orange, 4=red, 5=day-row (light blue bold)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts>
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FFFFFFFF"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FF1A4A1A"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FF5A3A00"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FF5A0000"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FF1A3A5A"/></font>
  </fonts>
  <fills>
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF1F4E79"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFC6EFCE"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFFEB9C"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFFC7CE"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFDCE6F1"/></patternFill></fill>
  </fills>
  <borders><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="3" fillId="4" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="4" fillId="5" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="5" fillId="6" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
  </cellXfs>
</styleSheet>';

        $wbXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $wbXml .= '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';
        $wbXml .= '<sheets><sheet name="Asistencia" sheetId="1" r:id="rId1"/></sheets></workbook>';

        $wbRels  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $wbRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $wbRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>';
        $wbRels .= '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        $wbRels .= '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $wbRels .= '</Relationships>';

        $rootRels  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $rootRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $rootRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>';
        $rootRels .= '</Relationships>';

        $contentTypes  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $contentTypes .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
        $contentTypes .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
        $contentTypes .= '<Default Extension="xml" ContentType="application/xml"/>';
        $contentTypes .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        $contentTypes .= '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        $contentTypes .= '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>';
        $contentTypes .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        $contentTypes .= '</Types>';

        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml',        $contentTypes);
        $zip->addFromString('_rels/.rels',                $rootRels);
        $zip->addFromString('xl/workbook.xml',            $wbXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/worksheets/sheet1.xml',   $sheetXml);
        $zip->addFromString('xl/sharedStrings.xml',       $ssXml);
        $zip->addFromString('xl/styles.xml',              $stylesXml);
        $zip->close();

        $data = file_get_contents($tmpFile);
        unlink($tmpFile);
        return $data;
    }

    /**
     * Build a minimal XLSX binary string using ZipArchive.
     * Supports bold headers and per-row fill colors.
     */
    private function buildXlsx(array $headers, array $rows, int $statusColIndex = 6): string
    {
        // Shared strings table
        $strings  = [];
        $strIndex = [];
        $addStr = function(string $val) use (&$strings, &$strIndex): int {
            if (!isset($strIndex[$val])) {
                $strIndex[$val] = count($strings);
                $strings[] = $val;
            }
            return $strIndex[$val];
        };

        // Style indices (defined in styles.xml)
        // 0 = normal, 1 = bold header (dark blue bg), 2 = green fill, 3 = orange fill, 4 = red fill
        $styleNormal  = 0;
        $styleHeader  = 1;
        $styleGreen   = 2;
        $styleOrange  = 3;
        $styleRed     = 4;

        $statusStyle = [
            'on_time' => $styleGreen,
            'late'    => $styleOrange,
            'absent'  => $styleRed,
        ];

        // --- sheet data ---
        $sheetXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $sheetXml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $sheetXml .= '<sheetData>';

        // Header row
        $sheetXml .= '<row r="1">';
        foreach ($headers as $ci => $h) {
            $col = $this->xlsxColName($ci) . '1';
            $si  = $addStr($h);
            $sheetXml .= '<c r="'.$col.'" t="s" s="'.$styleHeader.'"><v>'.$si.'</v></c>';
        }
        $sheetXml .= '</row>';

        // Data rows
        foreach ($rows as $ri => $rowInfo) {
            $rn  = $ri + 2;
            $st  = $rowInfo['status'];
            $sheetXml .= '<row r="'.$rn.'">';
            foreach ($rowInfo['data'] as $ci => $val) {
                $col    = $this->xlsxColName($ci) . $rn;
                $cellSt = ($ci === $statusColIndex) ? ($statusStyle[$st] ?? $styleNormal) : $styleNormal;
                $si     = $addStr((string) $val);
                $sheetXml .= '<c r="'.$col.'" t="s" s="'.$cellSt.'"><v>'.$si.'</v></c>';
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';

        // --- shared strings ---
        $ssXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $ssXml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.count($strings).'" uniqueCount="'.count($strings).'">';
        foreach ($strings as $s) {
            $ssXml .= '<si><t xml:space="preserve">'.htmlspecialchars($s, ENT_XML1, 'UTF-8').'</t></si>';
        }
        $ssXml .= '</sst>';

        // --- styles ---
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts>
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><sz val="11"/><name val="Calibri"/><b/><color rgb="FFFFFFFF"/></font>
    <font><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>
  </fonts>
  <fills>
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF1F4E79"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF27AE60"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF39C12"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFE74C3C"/></patternFill></fill>
  </fills>
  <borders><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="2" fillId="4" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
    <xf numFmtId="0" fontId="2" fillId="5" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
  </cellXfs>
</styleSheet>';

        // --- workbook ---
        $wbXml  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $wbXml .= '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';
        $wbXml .= '<sheets><sheet name="Asistencia" sheetId="1" r:id="rId1"/></sheets></workbook>';

        // --- relationships ---
        $wbRels  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $wbRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $wbRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>';
        $wbRels .= '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        $wbRels .= '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $wbRels .= '</Relationships>';

        $rootRels  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $rootRels .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        $rootRels .= '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>';
        $rootRels .= '</Relationships>';

        $contentTypes  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $contentTypes .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
        $contentTypes .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
        $contentTypes .= '<Default Extension="xml" ContentType="application/xml"/>';
        $contentTypes .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
        $contentTypes .= '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        $contentTypes .= '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>';
        $contentTypes .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';
        $contentTypes .= '</Types>';

        // --- pack into ZIP ---
        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml',            $contentTypes);
        $zip->addFromString('_rels/.rels',                    $rootRels);
        $zip->addFromString('xl/workbook.xml',                $wbXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels',     $wbRels);
        $zip->addFromString('xl/worksheets/sheet1.xml',       $sheetXml);
        $zip->addFromString('xl/sharedStrings.xml',           $ssXml);
        $zip->addFromString('xl/styles.xml',                  $stylesXml);
        $zip->close();

        $data = file_get_contents($tmpFile);
        unlink($tmpFile);
        return $data;
    }

    private function xlsxColName(int $index): string
    {
        $col = '';
        $index++;
        while ($index > 0) {
            $rem  = ($index - 1) % 26;
            $col  = chr(65 + $rem) . $col;
            $index = (int)(($index - $rem) / 26);
        }
        return $col;
    }

    /**
     * Export attendance data to PDF.
     */
    public function exportAttendancePDF(
        ?string $startDate = null,
        ?string $endDate   = null,
        ?string $userType  = null,
        int $levelId = 0, int $gradeId = 0, int $sectionId = 0
    ): void {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $where = "WHERE 1=1";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";
        $where .= $this->getUserTypeFilter($userType);

        $extraJoins      = '';
        $extraSelect     = '';
        $isStudentExport = ($userType === 'students');
        if ($isStudentExport) {
            $af = $this->getStudentAcademicFilter($levelId, $gradeId, $sectionId);
            $where      .= $af['where'];
            $extraJoins  = $this->getStudentAcademicDisplayJoins($levelId, $gradeId);
            $extraSelect = ", slv.name AS nivel_name, sg.name AS grado_name, ssc.name AS seccion_name";
        }

        $sql = "SELECT al.date, u.lastname, u.firstname, u.username,
                       CASE
                           WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                           WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                           WHEN u.status = ".DRH." THEN 'Administrativo'
                           WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                           WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                           WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                           WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                           WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                           ELSE 'Alumno'
                       END as role,
                       al.check_in, al.status, al.method, s.name as schedule_name, al.notes
                       $extraSelect
                FROM $logTable al
                INNER JOIN $userTable u ON al.user_id = u.id
                LEFT JOIN $adminTable adm ON u.id = adm.user_id
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $extraJoins
                $where
                ORDER BY al.date DESC, u.lastname ASC";
        $result = Database::query($sql);

        $records    = [];
        $cntTotal   = 0;
        $cntOnTime  = 0;
        $cntLate    = 0;
        $cntAbsent  = 0;
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $row['check_in_time'] = date('H:i:s', strtotime(api_get_local_time($row['check_in'])));
            $records[] = $row;
            $cntTotal++;
            if ($row['status'] === 'on_time')     $cntOnTime++;
            elseif ($row['status'] === 'late')    $cntLate++;
            elseif ($row['status'] === 'absent')  $cntAbsent++;
        }

        $dateRange = '';
        if ($startDate && $endDate) {
            $dateRange = "Del $startDate al $endDate";
        } elseif ($startDate) {
            $dateRange = "Desde $startDate";
        } elseif ($endDate) {
            $dateRange = "Hasta $endDate";
        }

        $this->assign('records',           $records);
        $this->assign('is_student_export', $isStudentExport);
        $this->assign('stats', [
            'total'   => $cntTotal,
            'on_time' => $cntOnTime,
            'late'    => $cntLate,
            'absent'  => $cntAbsent,
        ]);
        $this->assign('date_range',   $dateRange);
        $this->assign('report_date',  date('d/m/Y H:i'));
        $this->assign('institution',  api_get_setting('Institution'));

        $content = $this->fetch('attendance/pdf.tpl');

        $filename = 'asistencia_' . date('Y-m-d_His');

        $params = [
            'filename' => $filename,
            'pdf_title' => 'Reporte de Asistencia',
            'pdf_description' => $dateRange,
            'format' => 'A4-L',
            'orientation' => 'L',
        ];

        $pdf = new PDF($params['format'], $params['orientation']);
        $pdf->content_to_pdf($content, null, $filename, null, 'D');
    }

    /**
     * Build individual attendance data for one user in a date range:
     * user info + records (real logs plus synthetic absents on active dates) + stats.
     */
    private function getIndividualAttendanceData(int $userId, ?string $startDate, ?string $endDate): array
    {
        $logTable      = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_LOG);
        $userTable     = Database::get_main_table(TABLE_MAIN_USER);
        $scheduleTable = Database::get_main_table(self::TABLE_SCHOOL_ATTENDANCE_SCHEDULE);
        $adminTable    = Database::get_main_table(TABLE_MAIN_ADMIN);

        $userSql = "SELECT u.id, u.firstname, u.lastname, u.username,
                           CASE
                               WHEN adm.user_id IS NOT NULL THEN 'Administrativo'
                               WHEN u.status = ".COURSEMANAGER." THEN 'Docente'
                               WHEN u.status = ".DRH." THEN 'Administrativo'
                               WHEN u.status = ".SCHOOL_SECRETARY." THEN 'Secretaria'
                               WHEN u.status = ".SCHOOL_AUXILIARY." THEN 'Auxiliar'
                               WHEN u.status = ".SCHOOL_DIRECTOR." THEN 'Director(a)'
                               WHEN u.status = ".SCHOOL_PARENT." THEN 'Padre de familia'
                               WHEN u.status = ".SCHOOL_GUARDIAN." THEN 'Apoderado'
                               ELSE 'Alumno'
                           END as role
                    FROM $userTable u
                    LEFT JOIN $adminTable adm ON u.id = adm.user_id
                    WHERE u.id = $userId LIMIT 1";
        $user = Database::fetch_array(Database::query($userSql), 'ASSOC');
        if (!$user) {
            return ['user' => null, 'records' => [], 'stats' => []];
        }

        $where = "WHERE al.user_id = $userId";
        if ($startDate) $where .= " AND al.date >= '".Database::escape_string($startDate)."'";
        if ($endDate)   $where .= " AND al.date <= '".Database::escape_string($endDate)."'";

        $sql = "SELECT al.date, al.check_in, al.status, al.method, al.notes, s.name as schedule_name
                FROM $logTable al
                LEFT JOIN $scheduleTable s ON al.schedule_id = s.id
                $where
                ORDER BY al.date DESC";
        $result = Database::query($sql);

        $records      = [];
        $existingKeys = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $existingKeys[$row['date']] = true;
            $records[] = $row;
        }

        // Synthetic absents: active dates (any log in the platform) without a record for this user
        foreach ($this->getActiveDatesInRange($startDate, $endDate) as $date) {
            if (isset($existingKeys[$date])) continue;
            $records[] = [
                'date'          => $date,
                'check_in'      => null,
                'status'        => 'absent',
                'method'        => null,
                'notes'         => null,
                'schedule_name' => null,
            ];
        }
        usort($records, fn($a, $b) => strcmp($b['date'], $a['date']));

        $stats = ['total' => 0, 'on_time' => 0, 'late' => 0, 'absent' => 0];
        foreach ($records as $r) {
            $stats['total']++;
            if (isset($stats[$r['status']])) $stats[$r['status']]++;
        }

        return ['user' => $user, 'records' => $records, 'stats' => $stats];
    }

    /**
     * Export individual attendance report to Excel for one user.
     */
    public function exportAttendanceExcelIndividual(int $userId, ?string $startDate = null, ?string $endDate = null): void
    {
        $data = $this->getIndividualAttendanceData($userId, $startDate, $endDate);
        if (empty($data['user'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
            exit;
        }
        $user = $data['user'];

        $headers      = ['Apellidos y Nombres', 'Usuario', 'Rol', 'Fecha', 'Hora de entrada', 'Estado', 'Metodo', 'Turno', 'Observaciones'];
        $statusLabels = ['on_time' => 'Asistio puntualmente', 'late' => 'Asistio con tardanza', 'absent' => 'No asistio'];
        $methodLabels = ['qr' => 'QR', 'manual' => 'Manual'];
        $fullName     = trim(($user['lastname'] ?? '') . ', ' . ($user['firstname'] ?? ''));

        $rows = [];
        foreach ($data['records'] as $row) {
            $checkIn = !empty($row['check_in']) ? date('H:i:s', strtotime(api_get_local_time($row['check_in']))) : '-';
            $rows[] = [
                'data' => [
                    $fullName,
                    $user['username'] ?? '',
                    $user['role'] ?? '',
                    $row['date'],
                    $checkIn,
                    $statusLabels[$row['status']] ?? $row['status'],
                    ($row['status'] === 'absent') ? '-' : (!empty($row['method']) ? ($methodLabels[$row['method']] ?? $row['method']) : '-'),
                    $row['schedule_name'] ?? '-',
                    $row['notes'] ?? '',
                ],
                'status' => $row['status'],
            ];
        }

        $xlsx     = $this->buildXlsx($headers, $rows, 5);
        $filename = 'asistencia_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $user['username'] ?? 'usuario') . '_' . date('Y-m-d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($xlsx));
        header('Cache-Control: max-age=0');
        echo $xlsx;
        exit;
    }

    /**
     * Export individual attendance report to PDF for one user.
     */
    public function exportAttendancePDFIndividual(int $userId, ?string $startDate = null, ?string $endDate = null): void
    {
        $data = $this->getIndividualAttendanceData($userId, $startDate, $endDate);
        if (empty($data['user'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado']);
            exit;
        }
        $user = $data['user'];

        $records = [];
        foreach ($data['records'] as $row) {
            $row['check_in_time'] = !empty($row['check_in'])
                ? date('H:i:s', strtotime(api_get_local_time($row['check_in'])))
                : '-';
            $records[] = $row;
        }

        $dateRange = '';
        if ($startDate && $endDate) {
            $dateRange = "Del $startDate al $endDate";
        } elseif ($startDate) {
            $dateRange = "Desde $startDate";
        } elseif ($endDate) {
            $dateRange = "Hasta $endDate";
        }

        $this->assign('user_info',    $user);
        $this->assign('records',      $records);
        $this->assign('stats',        $data['stats']);
        $this->assign('date_range',   $dateRange);
        $this->assign('report_date',  date('d/m/Y H:i'));
        $this->assign('institution',  api_get_setting('Institution'));

        $content = $this->fetch('attendance/pdf_individual.tpl');

        $filename = 'asistencia_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $user['username'] ?? 'usuario') . '_' . date('Y-m-d_His');

        $pdf = new PDF('A4', 'P');
        $pdf->content_to_pdf($content, null, $filename, null, 'D');
    }

    // ==================== EXTRA PROFILE METHODS ====================

    /**
     * Get extra profile data for a user.
     */
    public function getExtraProfileData(int $userId): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_EXTRA_PROFILE);
        $sql = "SELECT * FROM $table WHERE user_id = $userId LIMIT 1";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');

        if (!$row) {
            return [
                'user_id'         => $userId,
                'document_type'   => '',
                'document_number' => '',
                'birthdate'       => '',
                'address'         => '',
                'address_reference' => '',
                'phone'           => '',
                'district'        => '',
                'province'        => '',
                'region'          => '',
                'sexo'            => '',
                'nacionalidad'    => '',
                'tipo_sangre'     => '',
                'peso'            => '',
                'estatura'        => '',
                'niveles_docente' => '',
                'working_days'    => '',
            ];
        }
        return $row;
    }

    /**
     * Save extra profile data for a user.
     */
    public function saveExtraProfileData(int $userId, array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_EXTRA_PROFILE);
        $now = api_get_utc_datetime();

        $validDocTypes = ['DNI', 'CE', 'PASAPORTE', 'OTRO'];
        $docType = in_array($data['document_type'], $validDocTypes) ? $data['document_type'] : 'DNI';

        $validSexo = ['F', 'M', ''];
        $sexo = in_array($data['sexo'] ?? '', $validSexo) ? ($data['sexo'] ?? '') : '';

        $validSangre = ['A+','A-','B+','B-','AB+','AB-','O+','O-',''];
        $tipoSangre = in_array($data['tipo_sangre'] ?? '', $validSangre) ? ($data['tipo_sangre'] ?? '') : '';

        $peso     = !empty($data['peso'])     ? (float) $data['peso']     : null;
        $estatura = !empty($data['estatura']) ? (float) $data['estatura'] : null;

        $params = [
            'document_type'    => $docType,
            'document_number'  => Database::escape_string(trim($data['document_number'] ?? '')),
            'birthdate'        => !empty($data['birthdate']) ? Database::escape_string($data['birthdate']) : null,
            'address'          => Database::escape_string(trim($data['address'] ?? '')),
            'address_reference'=> Database::escape_string(trim($data['address_reference'] ?? '')),
            'phone'            => Database::escape_string(trim($data['phone'] ?? '')),
            'district'         => Database::escape_string(trim($data['district'] ?? '')),
            'province'         => Database::escape_string(trim($data['province'] ?? '')),
            'region'           => Database::escape_string(trim($data['region'] ?? '')),
            'sexo'             => $sexo ?: null,
            'nacionalidad'     => Database::escape_string(trim($data['nacionalidad'] ?? '')),
            'tipo_sangre'      => $tipoSangre ?: null,
            'peso'             => $peso,
            'estatura'         => $estatura,
            'niveles_docente'  => Database::escape_string(implode(',', array_filter(array_map('trim', (array) ($data['niveles_docente'] ?? []))))),
            'working_days'     => Database::escape_string(implode(',', array_filter(array_map('trim', (array) ($data['working_days'] ?? []))))),
            'updated_at'       => $now,
        ];

        // Check if record exists
        $sql = "SELECT id FROM $table WHERE user_id = $userId LIMIT 1";
        $result = Database::query($sql);
        $existing = Database::fetch_array($result, 'ASSOC');

        if ($existing) {
            Database::update($table, $params, ['user_id = ?' => $userId]);
        } else {
            $params['user_id'] = $userId;
            Database::insert($table, $params);
        }

        return true;
    }

    // ==================== PAYMENT METHODS ====================

    /**
     * Get payment periods.
     */
    public function getPaymentPeriods(bool $activeOnly = false): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $where = $activeOnly ? " WHERE active = 1" : "";
        $sql = "SELECT * FROM $table $where ORDER BY year DESC, name ASC";
        $result = Database::query($sql);
        $periods = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $periods[] = $row;
        }
        return $periods;
    }

    /**
     * Save a payment period (create or update).
     */
    public function savePeriod(array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);

        $params = [
            'name' => Database::escape_string(trim($data['name'] ?? '')),
            'year' => (int) ($data['year'] ?? date('Y')),
            'admission_amount' => (float) ($data['admission_amount'] ?? 0),
            'enrollment_amount' => (float) ($data['enrollment_amount'] ?? 0),
            'monthly_amount' => (float) ($data['monthly_amount'] ?? 0),
            'months' => Database::escape_string(trim($data['months'] ?? '')),
            'active' => isset($data['active']) ? (int) $data['active'] : 1,
        ];

        if (empty($params['name'])) {
            return false;
        }

        $id = isset($data['id']) ? (int) $data['id'] : 0;

        if ($id > 0) {
            Database::update($table, $params, ['id = ?' => $id]);
        } else {
            $params['created_at'] = api_get_utc_datetime();
            Database::insert($table, $params);
        }

        return true;
    }

    /**
     * Delete a payment period and its related payments/discounts.
     */
    public function deletePeriod(int $id): bool
    {
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $paymentTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $discountTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);

        Database::delete($discountTable, ['period_id = ?' => $id]);
        Database::delete($paymentTable, ['period_id = ?' => $id]);
        Database::delete($periodTable, ['id = ?' => $id]);

        return true;
    }

    /**
     * Get students with payment status for a given period.
     */
    public function getStudentsByPeriod(int $periodId, ?string $search = null): array
    {
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $paymentTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $userTable    = Database::get_main_table(TABLE_MAIN_USER);
        $fichaTable   = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable     = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $yearTable    = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);

        // Get the period info
        $sql = "SELECT * FROM $periodTable WHERE id = $periodId";
        $result = Database::query($sql);
        $period = Database::fetch_array($result, 'ASSOC');
        if (!$period) {
            return [];
        }

        $months     = !empty($period['months']) ? explode(',', $period['months']) : [];
        $periodYear = (int) $period['year'];

        // Get all students with tipo_ingreso for this period's year
        $searchFilter = '';
        if (!empty($search)) {
            $search = Database::escape_string($search);
            $searchFilter = " AND (u.firstname LIKE '%$search%' OR u.lastname LIKE '%$search%' OR u.username LIKE '%$search%')";
        }

        $sql = "SELECT u.user_id, u.firstname, u.lastname, u.username,
                       m.tipo_ingreso
                FROM $userTable u
                LEFT JOIN $fichaTable f  ON f.user_id = u.user_id
                LEFT JOIN $matTable   m  ON m.ficha_id = f.id
                LEFT JOIN $yearTable  ay ON ay.id = m.academic_year_id AND ay.year = $periodYear
                WHERE u.status = " . STUDENT . "
                AND u.active = 1
                $searchFilter
                ORDER BY u.lastname, u.firstname";
        $result = Database::query($sql);

        $students = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $userId = (int) $row['user_id'];

            // Get payments for this student
            $sqlPayments = "SELECT type, month, status, amount, discount
                            FROM $paymentTable
                            WHERE period_id = $periodId AND user_id = $userId";
            $resPayments = Database::query($sqlPayments);

            $payments = ['admission' => null, 'enrollment' => null, 'months' => []];
            while ($p = Database::fetch_array($resPayments, 'ASSOC')) {
                if ($p['type'] === 'admission') {
                    $payments['admission'] = $p;
                } elseif ($p['type'] === 'enrollment') {
                    $payments['enrollment'] = $p;
                } else {
                    $payments['months'][(int) $p['month']] = $p;
                }
            }

            $row['payments'] = $payments;
            $students[] = $row;
        }

        return $students;
    }

    /**
     * Get all payments for a specific student in a period.
     */
    public function getStudentPayments(int $periodId, int $userId): array
    {
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $paymentTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $discountTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);

        // Get period
        $sql = "SELECT * FROM $periodTable WHERE id = $periodId";
        $result = Database::query($sql);
        $period = Database::fetch_array($result, 'ASSOC');
        if (!$period) {
            return [];
        }

        $months = !empty($period['months']) ? explode(',', $period['months']) : [];

        // Get discounts
        $discounts = $this->getDiscounts($periodId, $userId);

        // Get existing payments
        $sql = "SELECT * FROM $paymentTable WHERE period_id = $periodId AND user_id = $userId ORDER BY type, month";
        $result = Database::query($sql);
        $existingPayments = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            if ($row['type'] === 'admission') {
                $existingPayments['admission'] = $row;
            } elseif ($row['type'] === 'enrollment') {
                $existingPayments['enrollment'] = $row;
            } else {
                $existingPayments['month_' . $row['month']] = $row;
            }
        }

        // Build complete payment info
        $paymentInfo = [
            'period' => $period,
            'admission' => null,
            'enrollment' => null,
            'monthly' => [],
            'discounts' => $discounts,
            'total_paid' => 0,
            'total_pending' => 0,
            'total_discount' => 0,
        ];

        // Admission
        $admissionAmount = $this->getEffectiveAmount($periodId, $userId, 'admission');
        if (isset($existingPayments['admission'])) {
            $paymentInfo['admission'] = $existingPayments['admission'];
            if ($existingPayments['admission']['status'] === 'paid') {
                $paymentInfo['total_paid'] += (float) $existingPayments['admission']['amount'];
            } else {
                $paymentInfo['total_pending'] += $admissionAmount['final_amount'];
            }
            $paymentInfo['total_discount'] += (float) $existingPayments['admission']['discount'];
        } else {
            $paymentInfo['admission'] = [
                'status' => 'pending',
                'original_amount' => $admissionAmount['original_amount'],
                'discount' => $admissionAmount['discount_amount'],
                'amount' => $admissionAmount['final_amount'],
            ];
            $paymentInfo['total_pending'] += $admissionAmount['final_amount'];
        }

        // Enrollment
        $enrollAmount = $this->getEffectiveAmount($periodId, $userId, 'enrollment');
        if (isset($existingPayments['enrollment'])) {
            $paymentInfo['enrollment'] = $existingPayments['enrollment'];
            if ($existingPayments['enrollment']['status'] === 'paid') {
                $paymentInfo['total_paid'] += (float) $existingPayments['enrollment']['amount'];
            } else {
                $paymentInfo['total_pending'] += $enrollAmount['final_amount'];
            }
            $paymentInfo['total_discount'] += (float) $existingPayments['enrollment']['discount'];
        } else {
            $paymentInfo['enrollment'] = [
                'status' => 'pending',
                'original_amount' => $enrollAmount['original_amount'],
                'discount' => $enrollAmount['discount_amount'],
                'amount' => $enrollAmount['final_amount'],
            ];
            $paymentInfo['total_pending'] += $enrollAmount['final_amount'];
        }

        // Monthly
        foreach ($months as $m) {
            $m = (int) $m;
            $monthAmount = $this->getEffectiveAmount($periodId, $userId, 'monthly', $m);

            if (isset($existingPayments['month_' . $m])) {
                $paymentInfo['monthly'][$m] = $existingPayments['month_' . $m];
                if ($existingPayments['month_' . $m]['status'] === 'paid') {
                    $paymentInfo['total_paid'] += (float) $existingPayments['month_' . $m]['amount'];
                } else {
                    $paymentInfo['total_pending'] += $monthAmount['final_amount'];
                }
                $paymentInfo['total_discount'] += (float) $existingPayments['month_' . $m]['discount'];
            } else {
                $paymentInfo['monthly'][$m] = [
                    'status' => 'pending',
                    'original_amount' => $monthAmount['original_amount'],
                    'discount' => $monthAmount['discount_amount'],
                    'amount' => $monthAmount['final_amount'],
                ];
                $paymentInfo['total_pending'] += $monthAmount['final_amount'];
            }
        }

        return $paymentInfo;
    }

    /**
     * Save a payment record.
     */
    public function savePayment(array $data): int
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);

        $periodId = (int) ($data['period_id'] ?? 0);
        $userId = (int) ($data['user_id'] ?? 0);
        $type = in_array($data['type'] ?? '', ['admission', 'enrollment', 'monthly']) ? $data['type'] : '';
        $month = $type === 'monthly' ? (int) ($data['month'] ?? 0) : null;

        if (!$periodId || !$userId || !$type) {
            return 0;
        }

        // Calculate effective amount (with discounts)
        $amountInfo = $this->getEffectiveAmount($periodId, $userId, $type, $month);
        $finalAmount = $amountInfo['final_amount'];

        $newPayment = isset($data['amount']) ? (float) $data['amount'] : $finalAmount;

        // Check if a previous payment exists
        $monthCondition = $month !== null ? " AND month = $month" : " AND month IS NULL";
        $sql = "SELECT id, amount, notes, receipt_number, voucher FROM $table WHERE period_id = $periodId AND user_id = $userId AND type = '$type' $monthCondition LIMIT 1";
        $result = Database::query($sql);
        $existing = Database::fetch_array($result, 'ASSOC');

        // Accumulate: previous paid + new payment
        $previousAmount = $existing ? (float) $existing['amount'] : 0;
        $totalAmount = $previousAmount + $newPayment;

        // Cap at the effective amount
        if ($totalAmount > $finalAmount) {
            $totalAmount = $finalAmount;
        }

        $status = $totalAmount >= $finalAmount ? 'paid' : ($totalAmount > 0 ? 'partial' : 'pending');

        // Build notes with payment history
        $paymentDate = !empty($data['payment_date']) ? Database::escape_string($data['payment_date']) : date('Y-m-d');
        $paymentMethod = Database::escape_string($data['payment_method'] ?? 'cash');
        $reference = Database::escape_string($data['reference'] ?? '');
        $userNotes = Database::escape_string($data['notes'] ?? '');

        // Append payment entry to notes history
        $historyEntry = '[' . $paymentDate . '] S/' . number_format($newPayment, 2) . ' ' . $paymentMethod;
        if (!empty($reference)) {
            $historyEntry .= ' Ref:' . $reference;
        }
        if (!empty($userNotes)) {
            $historyEntry .= ' - ' . $userNotes;
        }

        $previousNotes = $existing ? ($existing['notes'] ?? '') : '';
        $allNotes = !empty($previousNotes) ? $previousNotes . "\n" . $historyEntry : $historyEntry;

        // Generate receipt number
        $receiptNumber = $this->generateReceiptNumber();

        $params = [
            'period_id' => $periodId,
            'user_id' => $userId,
            'type' => $type,
            'month' => $month,
            'amount' => $totalAmount,
            'discount' => $amountInfo['discount_amount'],
            'original_amount' => $amountInfo['original_amount'],
            'payment_date' => $paymentDate,
            'payment_method' => $paymentMethod,
            'reference' => $reference,
            'receipt_number' => $receiptNumber,
            'notes' => $allNotes,
            'status' => $status,
            'registered_by' => api_get_user_id(),
        ];

        // Add voucher if provided
        if (!empty($data['voucher'])) {
            $params['voucher'] = Database::escape_string($data['voucher']);
        }

        if ($existing) {
            $params['updated_at'] = api_get_utc_datetime();
            // Keep original receipt_number if exists
            if (!empty($existing['receipt_number'])) {
                unset($params['receipt_number']);
            }
            Database::update($table, $params, ['id = ?' => (int) $existing['id']]);
            return (int) $existing['id'];
        } else {
            $params['created_at'] = api_get_utc_datetime();
            $id = Database::insert($table, $params);
            return (int) $id;
        }
    }

    /**
     * Delete a payment record.
     */
    public function deletePayment(int $id): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        Database::delete($table, ['id = ?' => $id]);
        return true;
    }

    /**
     * Get payment summary/statistics for a period.
     */
    public function getPaymentSummary(int $periodId): array
    {
        $paymentTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);

        $sql = "SELECT
                    COUNT(DISTINCT user_id) as total_students,
                    SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_collected,
                    SUM(CASE WHEN status = 'pending' THEN original_amount - discount ELSE 0 END) as total_pending,
                    SUM(discount) as total_discounts,
                    COUNT(CASE WHEN type = 'enrollment' AND status = 'paid' THEN 1 END) as enrollments_paid,
                    COUNT(CASE WHEN type = 'monthly' AND status = 'paid' THEN 1 END) as monthly_paid
                FROM $paymentTable
                WHERE period_id = $periodId";
        $result = Database::query($sql);
        $stats = Database::fetch_array($result, 'ASSOC');

        return $stats ?: [
            'total_students' => 0,
            'total_collected' => 0,
            'total_pending' => 0,
            'total_discounts' => 0,
            'enrollments_paid' => 0,
            'monthly_paid' => 0,
        ];
    }

    /**
     * Get discounts for a period (optionally filtered by user).
     */
    public function getDiscounts(int $periodId, ?int $userId = null): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $userFilter = $userId ? " AND d.user_id = $userId" : "";
        $sql = "SELECT d.*, u.firstname, u.lastname, u.username
                FROM $table d
                INNER JOIN $userTable u ON d.user_id = u.user_id
                WHERE d.period_id = $periodId $userFilter
                ORDER BY u.lastname, u.firstname";
        $result = Database::query($sql);
        $discounts = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $discounts[] = $row;
        }
        return $discounts;
    }

    /**
     * Save a discount.
     */
    public function saveDiscount(array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);

        // Sanitize excluded_months: keep only comma-separated integers 1-12
        $excludedMonthsRaw = $data['excluded_months'] ?? '';
        $excludedMonths = '';
        if (!empty($excludedMonthsRaw)) {
            $parts = array_filter(array_map('intval', explode(',', $excludedMonthsRaw)), function ($m) {
                return $m >= 1 && $m <= 12;
            });
            $excludedMonths = implode(',', array_unique($parts));
        }

        $params = [
            'period_id' => (int) ($data['period_id'] ?? 0),
            'user_id' => (int) ($data['user_id'] ?? 0),
            'discount_type' => in_array($data['discount_type'] ?? '', ['percentage', 'fixed']) ? $data['discount_type'] : 'fixed',
            'discount_value' => (float) ($data['discount_value'] ?? 0),
            'applies_to' => in_array($data['applies_to'] ?? '', ['enrollment', 'monthly', 'all']) ? $data['applies_to'] : 'all',
            'reason' => Database::escape_string($data['reason'] ?? ''),
            'excluded_months' => $excludedMonths,
            'created_by' => api_get_user_id(),
            'created_at' => api_get_utc_datetime(),
        ];

        if (!$params['period_id'] || !$params['user_id'] || $params['discount_value'] <= 0) {
            return false;
        }

        $id = isset($data['id']) ? (int) $data['id'] : 0;
        if ($id > 0) {
            unset($params['created_by'], $params['created_at']);
            Database::update($table, $params, ['id = ?' => $id]);
        } else {
            Database::insert($table, $params);
        }

        return true;
    }

    /**
     * Delete a discount.
     */
    public function deleteDiscount(int $id): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_DISCOUNT);
        Database::delete($table, ['id = ?' => $id]);
        return true;
    }

    /**
     * Calculate the effective amount after discounts.
     */
    public function getEffectiveAmount(int $periodId, int $userId, string $type, ?int $month = null): array
    {
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);

        // Get period
        $sql = "SELECT * FROM $periodTable WHERE id = $periodId";
        $result = Database::query($sql);
        $period = Database::fetch_array($result, 'ASSOC');

        if (!$period) {
            return ['original_amount' => 0, 'discount_amount' => 0, 'final_amount' => 0];
        }

        // Try to resolve price by student's level/grade
        $resolvedPrice = $this->resolveStudentPriceInternal($periodId, $userId, $period);

        // CONTINUACION students are exempt from admission fee
        if ($type === 'admission') {
            $matTable   = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
            $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
            $yearTable  = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
            $tipoSql    = "SELECT m.tipo_ingreso
                           FROM $matTable m
                           JOIN $fichaTable f  ON f.id  = m.ficha_id
                           JOIN $yearTable  ay ON ay.id = m.academic_year_id
                           WHERE f.user_id = $userId AND ay.year = " . (int) $period['year'] . "
                           LIMIT 1";
            $tipoRow = Database::fetch_array(Database::query($tipoSql), 'ASSOC');
            if ($tipoRow && $tipoRow['tipo_ingreso'] === 'CONTINUACION') {
                return ['original_amount' => 0, 'discount_amount' => 0, 'final_amount' => 0];
            }
        }

        if ($type === 'admission') {
            $originalAmount = (float) $resolvedPrice['admission_amount'];
        } elseif ($type === 'enrollment') {
            $originalAmount = (float) $resolvedPrice['enrollment_amount'];
        } else {
            $originalAmount = (float) $resolvedPrice['monthly_amount'];
        }

        // Get applicable discounts
        $discounts = $this->getDiscounts($periodId, $userId);

        $totalDiscount = 0;
        foreach ($discounts as $d) {
            $appliesTo = $d['applies_to'];
            if ($appliesTo === 'all' || $appliesTo === $type) {
                // Skip if this month is excluded for monthly discounts
                if ($type === 'monthly' && $month !== null && !empty($d['excluded_months'])) {
                    $excludedList = array_map('intval', explode(',', $d['excluded_months']));
                    if (in_array($month, $excludedList)) {
                        continue;
                    }
                }
                if ($d['discount_type'] === 'percentage') {
                    $totalDiscount += $originalAmount * ((float) $d['discount_value'] / 100);
                } else {
                    $totalDiscount += (float) $d['discount_value'];
                }
            }
        }

        $totalDiscount = min($totalDiscount, $originalAmount);
        $finalAmount = $originalAmount - $totalDiscount;

        return [
            'original_amount' => $originalAmount,
            'discount_amount' => $totalDiscount,
            'final_amount' => $finalAmount,
        ];
    }

    /**
     * Resolve student price based on their classroom level/grade.
     * Priority: 1) Grade override, 2) Level price, 3) Period defaults.
     */
    private function resolveStudentPriceInternal(int $periodId, int $userId, array $period): array
    {
        $defaults = [
            'admission_amount' => (float) $period['admission_amount'],
            'enrollment_amount' => (float) $period['enrollment_amount'],
            'monthly_amount' => (float) $period['monthly_amount'],
        ];

        $priceTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD_PRICE);
        $classroomTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM);
        $csTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_CLASSROOM_STUDENT);
        $yearTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_YEAR);
        $gradeTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);

        // Find student's classroom for this period's year
        $sql = "SELECT c.grade_id, g.level_id
                FROM $csTable cs
                INNER JOIN $classroomTable c ON cs.classroom_id = c.id
                INNER JOIN $yearTable y ON c.academic_year_id = y.id
                INNER JOIN $gradeTable g ON c.grade_id = g.id
                WHERE cs.user_id = " . (int) $userId . "
                AND y.year = " . (int) $period['year'] . "
                LIMIT 1";
        $result = Database::query($sql);
        $classroom = Database::fetch_array($result, 'ASSOC');

        if (!$classroom) {
            return $defaults;
        }

        $gradeId = (int) $classroom['grade_id'];
        $levelId = (int) $classroom['level_id'];

        // 1) Grade-specific price
        $sql = "SELECT * FROM $priceTable
                WHERE period_id = $periodId AND level_id = $levelId AND grade_id = $gradeId
                LIMIT 1";
        $result = Database::query($sql);
        $gradePrice = Database::fetch_array($result, 'ASSOC');
        if ($gradePrice) {
            return [
                'admission_amount' => (float) $gradePrice['admission_amount'],
                'enrollment_amount' => (float) $gradePrice['enrollment_amount'],
                'monthly_amount' => (float) $gradePrice['monthly_amount'],
            ];
        }

        // 2) Level price
        $sql = "SELECT * FROM $priceTable
                WHERE period_id = $periodId AND level_id = $levelId AND grade_id IS NULL
                LIMIT 1";
        $result = Database::query($sql);
        $levelPrice = Database::fetch_array($result, 'ASSOC');
        if ($levelPrice) {
            return [
                'admission_amount' => (float) $levelPrice['admission_amount'],
                'enrollment_amount' => (float) $levelPrice['enrollment_amount'],
                'monthly_amount' => (float) $levelPrice['monthly_amount'],
            ];
        }

        // 3) Period defaults
        return $defaults;
    }

    /**
     * Get payment report data for a period, optionally filtered by month.
     */
    public function getPaymentReport(int $periodId, ?int $month = null): array
    {
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $paymentTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        // Get period
        $sql = "SELECT * FROM $periodTable WHERE id = $periodId";
        $result = Database::query($sql);
        $period = Database::fetch_array($result, 'ASSOC');
        if (!$period) {
            return [];
        }

        $months = !empty($period['months']) ? explode(',', $period['months']) : [];

        // Get all active students
        $sql = "SELECT u.user_id, u.firstname, u.lastname, u.username
                FROM $userTable u
                WHERE u.status = ".STUDENT." AND u.active = 1
                ORDER BY u.lastname, u.firstname";
        $result = Database::query($sql);

        $students = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $students[$row['user_id']] = $row;
        }

        if (empty($students)) {
            return ['period' => $period, 'months' => $months, 'paid' => [], 'debtors' => [], 'summary' => [], 'chart_data' => []];
        }

        $userIds = implode(',', array_keys($students));

        // Build month filter
        $monthFilter = '';
        if ($month !== null) {
            $monthFilter = " AND ((p.type = 'monthly' AND p.month = $month) OR p.type = 'enrollment')";
        }

        // Get all payments for the period
        $sql = "SELECT p.user_id, p.type, p.month, p.status, p.amount, p.discount, p.original_amount,
                       p.payment_date, p.payment_method, p.reference
                FROM $paymentTable p
                WHERE p.period_id = $periodId AND p.user_id IN ($userIds) $monthFilter";
        $result = Database::query($sql);

        $paymentsByUser = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $uid = (int) $row['user_id'];
            if (!isset($paymentsByUser[$uid])) {
                $paymentsByUser[$uid] = [];
            }
            $key = $row['type'] === 'enrollment' ? 'enrollment' : 'month_' . $row['month'];
            $paymentsByUser[$uid][$key] = $row;
        }

        // Classify students
        $paid = [];
        $debtors = [];

        // Per-month summary for chart
        $monthSummary = [];
        foreach ($months as $m) {
            $m = (int) $m;
            $monthSummary[$m] = ['paid_count' => 0, 'pending_count' => 0, 'paid_amount' => 0, 'pending_amount' => 0];
        }

        foreach ($students as $uid => $student) {
            $userPayments = $paymentsByUser[$uid] ?? [];
            $studentDebt = 0;
            $studentPaid = 0;
            $studentDetail = $student;
            $studentDetail['items'] = [];

            // Check enrollment
            if (isset($userPayments['enrollment']) && $userPayments['enrollment']['status'] === 'paid') {
                $studentPaid += (float) $userPayments['enrollment']['amount'];
            } else {
                $studentDebt += (float) $period['enrollment_amount'];
            }

            // Check monthly
            $targetMonths = $month !== null ? [$month] : $months;
            foreach ($targetMonths as $m) {
                $m = (int) $m;
                $key = 'month_' . $m;
                if (isset($userPayments[$key]) && $userPayments[$key]['status'] === 'paid') {
                    $studentPaid += (float) $userPayments[$key]['amount'];
                    if (isset($monthSummary[$m])) {
                        $monthSummary[$m]['paid_count']++;
                        $monthSummary[$m]['paid_amount'] += (float) $userPayments[$key]['amount'];
                    }
                    $studentDetail['items'][] = [
                        'month' => $m,
                        'status' => 'paid',
                        'amount' => (float) $userPayments[$key]['amount'],
                        'payment_date' => $userPayments[$key]['payment_date'],
                        'reference' => $userPayments[$key]['reference'],
                        'payment_method' => $userPayments[$key]['payment_method'],
                    ];
                } else {
                    $effectiveAmount = (float) $period['monthly_amount'];
                    $partialAmount = 0;
                    $status = 'pending';

                    if (isset($userPayments[$key]) && $userPayments[$key]['status'] === 'partial') {
                        $partialAmount = (float) $userPayments[$key]['amount'];
                        $studentPaid += $partialAmount;
                        $studentDebt += $effectiveAmount - $partialAmount;
                        $status = 'partial';
                        if (isset($monthSummary[$m])) {
                            $monthSummary[$m]['paid_amount'] += $partialAmount;
                            $monthSummary[$m]['pending_amount'] += $effectiveAmount - $partialAmount;
                            $monthSummary[$m]['pending_count']++;
                        }
                    } else {
                        $studentDebt += $effectiveAmount;
                        if (isset($monthSummary[$m])) {
                            $monthSummary[$m]['pending_count']++;
                            $monthSummary[$m]['pending_amount'] += $effectiveAmount;
                        }
                    }

                    $studentDetail['items'][] = [
                        'month' => $m,
                        'status' => $status,
                        'amount' => $partialAmount,
                        'pending' => $effectiveAmount - $partialAmount,
                        'payment_date' => null,
                        'reference' => null,
                        'payment_method' => null,
                    ];
                }
            }

            $studentDetail['total_paid'] = $studentPaid;
            $studentDetail['total_debt'] = $studentDebt;

            if ($studentDebt > 0) {
                $debtors[] = $studentDetail;
            } else {
                $paid[] = $studentDetail;
            }
        }

        // Chart data
        $chartLabels = [];
        $chartPaid = [];
        $chartPending = [];
        $chartPaidCount = [];
        $chartPendingCount = [];

        $monthNames = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
        ];

        foreach ($months as $m) {
            $m = (int) $m;
            $chartLabels[] = $monthNames[$m] ?? $m;
            $chartPaid[] = round($monthSummary[$m]['paid_amount'], 2);
            $chartPending[] = round($monthSummary[$m]['pending_amount'], 2);
            $chartPaidCount[] = $monthSummary[$m]['paid_count'];
            $chartPendingCount[] = $monthSummary[$m]['pending_count'];
        }

        $totalStudents = count($students);
        $totalPaidStudents = count($paid);
        $totalDebtors = count($debtors);
        $totalCollected = array_sum($chartPaid);
        $totalPending = array_sum($chartPending);

        return [
            'period' => $period,
            'months' => $months,
            'paid' => $paid,
            'debtors' => $debtors,
            'summary' => [
                'total_students' => $totalStudents,
                'total_paid_students' => $totalPaidStudents,
                'total_debtors' => $totalDebtors,
                'total_collected' => $totalCollected,
                'total_pending' => $totalPending,
            ],
            'chart_data' => [
                'labels' => $chartLabels,
                'paid' => $chartPaid,
                'pending' => $chartPending,
                'paid_count' => $chartPaidCount,
                'pending_count' => $chartPendingCount,
            ],
        ];
    }

    /**
     * Export payment report as CSV.
     */
    public function exportPaymentReportCSV(int $periodId, ?int $month = null, string $filter = 'all'): void
    {
        $report = $this->getPaymentReport($periodId, $month);
        if (empty($report)) {
            return;
        }

        $period = $report['period'];
        $monthNames = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $filterLabel = $filter === 'debtors' ? 'deudores' : ($filter === 'paid' ? 'pagados' : 'todos');
        $monthLabel = $month !== null ? '_' . ($monthNames[$month] ?? $month) : '';
        $filename = 'reporte_pagos_' . $period['name'] . $monthLabel . '_' . $filterLabel . '_' . date('Y-m-d') . '.csv';
        $filename = str_replace(' ', '_', $filename);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header
        fputcsv($output, [
            'Apellidos', 'Nombres', 'Usuario', 'Mes', 'Estado',
            'Monto Pagado', 'Monto Pendiente', 'Fecha de Pago', 'Metodo', 'Referencia'
        ], ';');

        $students = [];
        if ($filter === 'debtors') {
            $students = $report['debtors'];
        } elseif ($filter === 'paid') {
            $students = $report['paid'];
        } else {
            $students = array_merge($report['paid'], $report['debtors']);
        }

        usort($students, function ($a, $b) {
            return strcmp($a['lastname'], $b['lastname']);
        });

        foreach ($students as $student) {
            foreach ($student['items'] as $item) {
                $mName = $monthNames[$item['month']] ?? $item['month'];
                $statusLabel = $item['status'] === 'paid' ? 'Pagado' : ($item['status'] === 'partial' ? 'Parcial' : 'Pendiente');
                $pending = $item['pending'] ?? ($item['status'] === 'paid' ? 0 : (float) $period['monthly_amount'] - (float) $item['amount']);

                fputcsv($output, [
                    $student['lastname'],
                    $student['firstname'],
                    $student['username'],
                    $mName,
                    $statusLabel,
                    number_format((float) $item['amount'], 2, '.', ''),
                    number_format($pending, 2, '.', ''),
                    $item['payment_date'] ?? '-',
                    $item['payment_method'] ?? '-',
                    $item['reference'] ?? '-',
                ], ';');
            }
        }

        // Summary row
        fputcsv($output, [], ';');
        fputcsv($output, ['RESUMEN'], ';');
        fputcsv($output, ['Total Alumnos', $report['summary']['total_students']], ';');
        fputcsv($output, ['Al dia', $report['summary']['total_paid_students']], ';');
        fputcsv($output, ['Con deuda', $report['summary']['total_debtors']], ';');
        fputcsv($output, ['Total Recaudado', 'S/ ' . number_format($report['summary']['total_collected'], 2, '.', '')], ';');
        fputcsv($output, ['Total Pendiente', 'S/ ' . number_format($report['summary']['total_pending'], 2, '.', '')], ';');

        fclose($output);
        exit;
    }

    /**
     * Generate a unique correlative receipt number.
     * Format: YYYY-NNNNN (e.g., 2026-00001)
     */
    public function generateReceiptNumber(): string
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $year = date('Y');
        $prefix = $year . '-';

        $sql = "SELECT receipt_number FROM $table
                WHERE receipt_number LIKE '$prefix%'
                ORDER BY receipt_number DESC LIMIT 1";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');

        if ($row && !empty($row['receipt_number'])) {
            $lastNumber = (int) substr($row['receipt_number'], strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    // ==================== PRODUCTS ====================

    /**
     * Get all product categories.
     */
    public function getProductCategories(bool $activeOnly = false): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        $where = $activeOnly ? "WHERE active = 1" : "";
        $sql = "SELECT * FROM $table $where ORDER BY name ASC";
        $result = Database::query($sql);
        $categories = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $categories[] = $row;
        }
        return $categories;
    }

    /**
     * Save (create or update) a product category.
     */
    public function saveProductCategory(array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        $id = isset($data['id']) ? (int) $data['id'] : 0;

        $params = [
            'name' => Database::escape_string($data['name']),
            'active' => isset($data['active']) ? (int) $data['active'] : 1,
        ];

        if ($id > 0) {
            Database::update($table, $params, ['id = ?' => $id]);
        } else {
            $params['created_at'] = date('Y-m-d H:i:s');
            Database::insert($table, $params);
        }
        return true;
    }

    /**
     * Delete a product category.
     */
    public function deleteProductCategory(int $id): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        Database::delete($table, ['id = ?' => $id]);
        return true;
    }

    /**
     * Get all products with category name.
     */
    public function getProducts(bool $activeOnly = false): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $catTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        $where = $activeOnly ? "WHERE p.active = 1" : "";
        $sql = "SELECT p.*, c.name as category_name
                FROM $table p
                LEFT JOIN $catTable c ON p.category_id = c.id
                $where ORDER BY p.name ASC";
        $result = Database::query($sql);
        $products = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $products[] = $row;
        }
        return $products;
    }

    /**
     * Get a single product by ID.
     */
    public function getProduct(int $id): ?array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $sql = "SELECT * FROM $table WHERE id = $id";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');
        return $row ?: null;
    }

    /**
     * Save (create or update) a product.
     */
    public function saveProduct(array $data): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $id = isset($data['id']) ? (int) $data['id'] : 0;

        $params = [
            'name' => Database::escape_string($data['name']),
            'description' => Database::escape_string($data['description'] ?? ''),
            'price' => (float) $data['price'],
            'category_id' => !empty($data['category_id']) ? (int) $data['category_id'] : null,
            'active' => isset($data['active']) ? (int) $data['active'] : 1,
        ];

        if ($id > 0) {
            Database::update($table, $params, ['id = ?' => $id]);
        } else {
            $params['created_at'] = date('Y-m-d H:i:s');
            Database::insert($table, $params);
        }
        return true;
    }

    /**
     * Delete a product.
     */
    public function deleteProduct(int $id): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        Database::delete($table, ['id = ?' => $id]);
        return true;
    }

    /**
     * Get product sales with filters.
     */
    public function getProductSales(array $filters = []): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_SALE);
        $productTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $where = "1=1";
        if (!empty($filters['product_id'])) {
            $where .= " AND s.product_id = " . (int) $filters['product_id'];
        }
        if (!empty($filters['user_id'])) {
            $where .= " AND s.user_id = " . (int) $filters['user_id'];
        }
        if (!empty($filters['date_from'])) {
            $dateFrom = Database::escape_string($filters['date_from']);
            $where .= " AND DATE(s.created_at) >= '$dateFrom'";
        }
        if (!empty($filters['date_to'])) {
            $dateTo = Database::escape_string($filters['date_to']);
            $where .= " AND DATE(s.created_at) <= '$dateTo'";
        }

        $catTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        $sql = "SELECT s.*, p.name as product_name, c.name as category_name,
                       u.firstname, u.lastname, u.username
                FROM $table s
                INNER JOIN $productTable p ON s.product_id = p.id
                LEFT JOIN $catTable c ON p.category_id = c.id
                INNER JOIN $userTable u ON s.user_id = u.user_id
                WHERE $where
                ORDER BY s.created_at DESC";
        $result = Database::query($sql);
        $sales = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $sales[] = $row;
        }
        return $sales;
    }

    /**
     * Save a product sale.
     */
    public function saveProductSale(array $data): int
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_SALE);

        $unitPrice = (float) $data['unit_price'];
        $quantity = max(1, (int) $data['quantity']);
        $discount = (float) ($data['discount'] ?? 0);
        $totalAmount = ($unitPrice * $quantity) - $discount;
        if ($totalAmount < 0) {
            $totalAmount = 0;
        }

        $params = [
            'product_id' => (int) $data['product_id'],
            'user_id' => (int) $data['user_id'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'payment_method' => Database::escape_string($data['payment_method'] ?? 'cash'),
            'reference' => Database::escape_string($data['reference'] ?? ''),
            'receipt_number' => $this->generateReceiptNumber(),
            'notes' => Database::escape_string($data['notes'] ?? ''),
            'status' => 'paid',
            'registered_by' => api_get_user_id(),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $id = Database::insert($table, $params);
        return (int) $id;
    }

    /**
     * Delete a product sale.
     */
    public function deleteProductSale(int $id): bool
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_SALE);
        Database::delete($table, ['id = ?' => $id]);
        return true;
    }

    /**
     * Get a product sale by ID with full details.
     */
    public function getProductSaleById(int $id): ?array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_SALE);
        $productTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $sql = "SELECT s.*, p.name as product_name, p.category,
                       u.firstname, u.lastname, u.username, u.email
                FROM $table s
                INNER JOIN $productTable p ON s.product_id = p.id
                INNER JOIN $userTable u ON s.user_id = u.user_id
                WHERE s.id = $id";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');

        if (!$row) {
            return null;
        }

        $extraProfile = $this->getExtraProfileData((int) $row['user_id']);
        $row['document_type'] = $extraProfile['document_type'] ?? '';
        $row['document_number'] = $extraProfile['document_number'] ?? '';

        return $row;
    }

    /**
     * Get product sales for a student (for student view).
     */
    public function getMyProductSales(int $userId): array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_SALE);
        $productTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT);

        $catTable = Database::get_main_table(self::TABLE_SCHOOL_PRODUCT_CATEGORY);
        $sql = "SELECT s.*, p.name as product_name, c.name as category_name
                FROM $table s
                INNER JOIN $productTable p ON s.product_id = p.id
                LEFT JOIN $catTable c ON p.category_id = c.id
                WHERE s.user_id = $userId
                ORDER BY s.created_at DESC";
        $result = Database::query($sql);
        $sales = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $sales[] = $row;
        }
        return $sales;
    }

    /**
     * Get a payment record by ID with full details.
     */
    public function getPaymentById(int $id): ?array
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT);
        $periodTable = Database::get_main_table(self::TABLE_SCHOOL_PAYMENT_PERIOD);
        $userTable = Database::get_main_table(TABLE_MAIN_USER);

        $sql = "SELECT p.*, pp.name as period_name, pp.year as period_year,
                       u.firstname, u.lastname, u.username, u.email
                FROM $table p
                INNER JOIN $periodTable pp ON p.period_id = pp.id
                INNER JOIN $userTable u ON p.user_id = u.user_id
                WHERE p.id = $id";
        $result = Database::query($sql);
        $row = Database::fetch_array($result, 'ASSOC');

        if (!$row) {
            return null;
        }

        // Get extra profile data (DNI)
        $extraProfile = $this->getExtraProfileData((int) $row['user_id']);
        $row['document_type'] = $extraProfile['document_type'] ?? '';
        $row['document_number'] = $extraProfile['document_number'] ?? '';

        return $row;
    }

    // =========================================================================
    // DEVOLUCIONES (Cuota de ingreso - Norma Minedu)
    // =========================================================================

    /**
     * Save a refund record linked to a withdrawn student.
     */
    public function saveRefund(array $data): int
    {
        $table = Database::get_main_table(self::TABLE_SCHOOL_REFUND);

        $contracted = max(1, (int) ($data['years_contracted'] ?? 1));
        $attended   = max(0, (int) ($data['years_attended']   ?? 0));
        $remaining  = max(0, $contracted - $attended);
        $paid       = max(0, (float) ($data['admission_paid'] ?? 0));
        $refund     = $contracted > 0 ? round($paid * ($remaining / $contracted), 2) : 0.00;

        $params = [
            'matricula_id'    => (int) ($data['matricula_id'] ?? 0),
            'ficha_id'        => (int) ($data['ficha_id'] ?? 0),
            'user_id'         => isset($data['user_id']) && $data['user_id'] ? (int) $data['user_id'] : null,
            'years_contracted'=> $contracted,
            'years_attended'  => $attended,
            'years_remaining' => $remaining,
            'admission_paid'  => $paid,
            'refund_amount'   => $refund,
            'notes'           => !empty($data['notes']) ? Database::escape_string(trim($data['notes'])) : null,
            'status'          => 'pending',
            'registered_by'   => api_get_user_id(),
            'created_at'      => api_get_utc_datetime(),
        ];

        return (int) Database::insert($table, $params);
    }

    /**
     * Get refund records, optionally filtered by status.
     * Returns records with student name and level info.
     */
    public function getRefunds(?string $status = null): array
    {
        $table      = Database::get_main_table(self::TABLE_SCHOOL_REFUND);
        $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable   = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);

        $where = '1=1';
        if ($status && in_array($status, ['pending', 'processed'])) {
            $where .= " AND r.status = '" . Database::escape_string($status) . "'";
        }

        $sql = "SELECT r.*,
                       f.apellido_paterno, f.apellido_materno, f.nombres, f.dni,
                       m.grade_id, m.academic_year_id,
                       g.name AS grade_name, g.level_id,
                       lv.name AS level_name
                FROM $table r
                JOIN $fichaTable f  ON f.id  = r.ficha_id
                JOIN $matTable   m  ON m.id  = r.matricula_id
                LEFT JOIN $gradeTable g   ON g.id  = m.grade_id
                LEFT JOIN $levelTable lv  ON lv.id = g.level_id
                WHERE $where
                ORDER BY r.created_at DESC";

        $result = Database::query($sql);
        $rows   = [];
        while ($row = Database::fetch_array($result, 'ASSOC')) {
            $ap = trim($row['apellido_paterno'] ?? '');
            $am = trim($row['apellido_materno'] ?? '');
            $n  = trim($row['nombres'] ?? '');
            $row['full_name'] = trim("$ap $am") ? trim("$ap $am") . ($n ? ", $n" : '') : $n;
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Update refund status (pending → processed).
     */
    public function updateRefundStatus(int $id, string $status): bool
    {
        if ($id <= 0 || !in_array($status, ['pending', 'processed'])) {
            return false;
        }
        $table  = Database::get_main_table(self::TABLE_SCHOOL_REFUND);
        $params = ['status' => $status];
        if ($status === 'processed') {
            $params['processed_date'] = date('Y-m-d');
            $params['processed_by']   = api_get_user_id();
        }
        Database::update($table, $params, ['id = ?' => $id]);
        return true;
    }

    /**
     * Delete a refund record.
     */
    public function deleteRefund(int $id): bool
    {
        if ($id <= 0) return false;
        Database::delete(Database::get_main_table(self::TABLE_SCHOOL_REFUND), ['id = ?' => $id]);
        return true;
    }

    /**
     * Get a single refund record with student and level info.
     */
    public function getRefundById(int $id): ?array
    {
        if ($id <= 0) return null;

        $table      = Database::get_main_table(self::TABLE_SCHOOL_REFUND);
        $fichaTable = Database::get_main_table(self::TABLE_SCHOOL_FICHA);
        $matTable   = Database::get_main_table(self::TABLE_SCHOOL_MATRICULA);
        $gradeTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_GRADE);
        $levelTable = Database::get_main_table(self::TABLE_SCHOOL_ACADEMIC_LEVEL);

        $sql = "SELECT r.*,
                       f.apellido_paterno, f.apellido_materno, f.nombres, f.dni, f.tipo_documento,
                       m.grade_id, m.academic_year_id,
                       g.name AS grade_name, g.level_id,
                       lv.name AS level_name
                FROM $table r
                JOIN $fichaTable f  ON f.id  = r.ficha_id
                JOIN $matTable   m  ON m.id  = r.matricula_id
                LEFT JOIN $gradeTable g   ON g.id  = m.grade_id
                LEFT JOIN $levelTable lv  ON lv.id = g.level_id
                WHERE r.id = $id
                LIMIT 1";

        $result = Database::query($sql);
        $row    = Database::fetch_array($result, 'ASSOC');
        if (!$row) return null;

        $ap = trim($row['apellido_paterno'] ?? '');
        $am = trim($row['apellido_materno'] ?? '');
        $n  = trim($row['nombres'] ?? '');
        $row['full_name'] = trim("$ap $am") ? trim("$ap $am") . ($n ? ", $n" : '') : $n;

        return $row;
    }
}

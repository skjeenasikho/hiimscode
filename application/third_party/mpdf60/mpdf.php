
<?php
/**
 * mPDF 6.0 to mPDF 8.3 Compatibility Wrapper
 *
 * Supports:
 * - Legacy CI3 controllers
 * - English + Hindi font handling
 * - Legacy WriteHTML modes
 * - Legacy Output destinations
 * - Existing mPDF methods and properties
 * - Existing page margins and layouts
 */

require_once APPPATH . 'third_party/mpdf83/vendor/autoload.php';

if (!class_exists('mPDF', false)) {

    class mPDF
    {
        private $pdf;

        private $tempDirectory;

        private $fontDirectory;

        /**
         * Constructor compatible with mPDF 6.0
         */
        public function __construct(
            $mode = '',
            $format = 'A4',
            $default_font_size = 0,
            $default_font = '',
            $margin_left = 15,
            $margin_right = 15,
            $margin_top = 16,
            $margin_bottom = 16,
            $margin_header = 9,
            $margin_footer = 9
        ) {

            // Temporary directory
            $this->tempDirectory = APPPATH . 'cache/mpdf';

            if (!is_dir($this->tempDirectory)) {
                @mkdir($this->tempDirectory, 0775, true);
            }

            if (!is_dir($this->tempDirectory) ||
                !is_writable($this->tempDirectory)) {

                throw new \RuntimeException(
                    'mPDF temp directory is not writable: ' .
                    $this->tempDirectory
                );
            }

            // Custom font directory
            $this->fontDirectory =
                APPPATH . 'third_party/mpdf83/fonts';

            if (!is_dir($this->fontDirectory)) {
                @mkdir($this->fontDirectory, 0775, true);
            }

            // Default mPDF configuration
            $configVars =
                (new \Mpdf\Config\ConfigVariables())->getDefaults();

            // Default font configuration
            $fontVars =
                (new \Mpdf\Config\FontVariables())->getDefaults();

            // Preserve built-in font directories
            $fontDir = array_merge(
                $configVars['fontDir'],
                [$this->fontDirectory]
            );

            // Preserve built-in fonts
            $fontData = $fontVars['fontdata'];

            /*
             * Hindi font registration
             *
             * Required file:
             * application/third_party/mpdf83/fonts/Lohit-Devanagari.ttf
             */

            $hindiFontFile =
                $this->fontDirectory . '/Lohit-Devanagari.ttf';

            if (is_file($hindiFontFile)) {

                $fontData['lohitdevanagari'] = [
                    'R' => 'Lohit-Devanagari.ttf',
                    'useOTL' => 0xFF
                ];
            }

            // English default font
            $selectedFont = $default_font
                ? $default_font
                : 'dejavusanscondensed';

            // mPDF initialization
            $this->pdf = new \Mpdf\Mpdf([

                'mode' => $mode ?: 'utf-8',

                'format' => $format ?: 'A4',

                'default_font_size' => $default_font_size ?: 0,

                'default_font' => $selectedFont,

                // Font configuration
                'fontDir' => $fontDir,

                'fontdata' => $fontData,

                // Original margins preserved
                'margin_left' => $margin_left,

                'margin_right' => $margin_right,

                'margin_top' => $margin_top,

                'margin_bottom' => $margin_bottom,

                'margin_header' => $margin_header,

                'margin_footer' => $margin_footer,

                // Temporary directory
                'tempDir' => $this->tempDirectory

            ]);

            /*
             * Language support
             *
             * These are enabled by default.
             * Existing controller values can override them.
             */

            $this->pdf->autoScriptToLang = true;

            $this->pdf->autoLangToFont = true;

            $this->pdf->baseScript = 1;

            $this->pdf->autoVietnamese = true;

            $this->pdf->autoArabic = true;
        }

        /**
         * Get underlying mPDF property
         */
        public function __get($name)
        {
            if (isset($this->pdf) &&
                property_exists($this->pdf, $name)) {

                return $this->pdf->$name;
            }

            return null;
        }

        /**
         * Set underlying mPDF property
         *
         * Important:
         * Legacy controller properties must reach
         * the actual mPDF object.
         */
        public function __set($name, $value)
        {
            if (isset($this->pdf)) {
                $this->pdf->$name = $value;
            }
        }

        /**
         * Check property
         */
        public function __isset($name)
        {
            return isset($this->pdf) &&
                isset($this->pdf->$name);
        }

        /**
         * Legacy WriteHTML compatibility
         *
         * Mode:
         * 0 = Normal HTML
         * 1 = CSS
         * 2 = HTML body
         * 3 = HTML header
         * 4 = HTML footer
         */
        public function WriteHTML(
            $html,
            $mode = 0,
            $init = true,
            $close = true
        ) {

            return $this->pdf->WriteHTML(
                $html,
                $mode,
                $init,
                $close
            );
        }

        /**
         * Legacy Output compatibility
         *
         * Output()       = Browser inline
         * Output($file)  = Save file
         * Output($file,'F') = Save file
         * Output($file,'D') = Download
         * Output($file,'I') = Inline
         * Output('', 'S')   = Return string
         */
        public function Output($filename = '', $dest = '')
        {
            if (empty($filename) && empty($dest)) {

                $dest = \Mpdf\Output\Destination::INLINE;

            } elseif (!empty($filename) && empty($dest)) {

                $dest = \Mpdf\Output\Destination::FILE;

            } else {

                switch (strtoupper($dest)) {

                    case 'I':

                        $dest =
                            \Mpdf\Output\Destination::INLINE;

                        break;

                    case 'D':

                        $dest =
                            \Mpdf\Output\Destination::DOWNLOAD;

                        break;

                    case 'F':

                        $dest =
                            \Mpdf\Output\Destination::FILE;

                        break;

                    case 'S':

                        $dest =
                            \Mpdf\Output\Destination::STRING_RETURN;

                        break;
                }
            }

            return $this->pdf->Output($filename, $dest);
        }

        /**
         * Forward other legacy methods to mPDF 8.3
         *
         * Examples:
         * SetDisplayMode()
         * SetHTMLHeader()
         * SetHTMLFooter()
         * AddPage()
         * SetWatermarkText()
         * SetWatermarkImage()
         */
        public function __call($method, $arguments)
        {
            if (method_exists($this->pdf, $method)) {

                return call_user_func_array(
                    [$this->pdf, $method],
                    $arguments
                );
            }

            throw new \BadMethodCallException(
                'mPDF method not supported: ' . $method
            );
        }
    }
}

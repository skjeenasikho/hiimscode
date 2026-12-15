<?php 
 final class ReportOptions{

    private const LIST = [
        [
            'name'          => 'JS Health Card Issue',
            'value'         => 'JSHealthCardIssue',
            'path'          => 'views/arogya/report/',
            'accessById'    => [509, 1106, 1695, 2041, 395, 2172, 110],
            'accessByGroup' => []
        ],
        [
            'name'          => 'JS Health Card Month',
            'value'         => 'JSHealthCardMonth',
            'path'          => 'views/arogya/report/',
            'accessById'    => [509, 1106, 1695, 2041, 395, 2172, 110],
            'accessByGroup' => []
        ],
        [
            'name'          => 'Doctor Reffer Report New',
            'value'         => 'DoctorRefferReportNew',
            'path'          => 'views/blocks/master_report/',
            'accessById'    => [509, 1106, 1695, 2041, 395, 2172, 110],
            'accessByGroup' => []
        ],
        [
            'name'          => 'Retail Sale Order For TPA',
            'value'         => 'RetailSaleOrderForTPA',
            'path'          => 'views/blocks/master_report/',
            'accessById'    => [509, 111],
            'accessByGroup' => [1, 2, 7, 34, 32]
        ],
        // [
        //     'name'          => 'Diagnostic Service Summary',
        //     'value'         => 'DiagnosticServiceSummary',
        //     'path'          => 'views/diagnosticServices/report/',
        //     'accessById'    => [509, 1106, 1695, 2041, 2172],
        //     'accessByGroup' => []
        // ]
    ];

    public static function all()
    {
        return self::LIST;
    }

    public static function dropDowns($id = 0, $groupId = 0 ){
        $options = self::all();
        $optionHtml = "";
        foreach($options as $key => $value){
            if( in_array($id, $value['accessById']) ||  in_array($groupId, $value['accessByGroup']) ){
                $optionHtml .= "<option value='{$value['value']}'>{$value['name']}</option>";
            }
        }
        return $optionHtml;
    }

    public static function template()
    {
        $viewArray = []; 
        foreach (self::all() as $opt) {
            $view = APPPATH . $opt['path'] . $opt['value'] . '.php';
            if (file_exists($view)) {
                $viewArray[] = $view;
            }
        }
        return $viewArray;
    }
 }
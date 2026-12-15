<?php 

    function renderDatatable($data){
        $id = $class = "";
        extract($data);
        $_tableAttributes = $_additionalClass = "";
        if( isset($additionalClasses) && is_array($additionalClasses) && count($additionalClasses) > 0 ){
            $_additionalClass = " ".implode(' ', $additionalClasses);
        }
        if(isset($tableAttributes) && $tableAttributes ){
            foreach($tableAttributes as $key => $value){
                $_tableAttributes .= " $key = '{$value}'";
            }
        }
        $table = "<table id='{$id}' style='display: none' class='table activate-select dt-responsive table-server_side table-{$class} {$_additionalClass}' 
                        {$_tableAttributes}>";
        $table .= "<thead>";
        if( isset($headers) && $headers){
            foreach($headers as $thName){
                if( isset($thName['style']) && is_array($thName['style']) ){
                    $style = 'style=';
                    foreach($thName['style'] as $styleKey => $styleValue){
                        $style .= '"'. $styleKey .': '. $styleValue .'";';
                    }
                }

                $thStyle = (isset($style) && !empty($style) ) ? $style : '';
                $table .= "<th {$thStyle} >{$thName['name']}</th>";
            }
        }
        $table .= "</thead>";
        $table .= "<tbody></tbody>";
        $table .= "</table>";
        if( isset($skalton) ){
            $table .= dataTableSkalton($data, $skalton);
        }

        return $table;
    }
    
    function dataTableSkalton($data, $rows){
        if(is_array($rows)){
            $rows = $rows[0];
        }
        extract($data);
       $html = '<table class="table activate-select dt-responsive table-server_side skeleton">';
                        $html .= "<thead>";
                        if( isset($headers) && $headers){
                            foreach($headers as $thName){
                                if( isset($thName['style']) && is_array($thName['style']) ){
                                    $style = 'style=';
                                    foreach($thName['style'] as $styleKey => $styleValue){
                                        $style .= '"'. $styleKey .': '. $styleValue .'";';
                                    }
                                }
                
                                $thStyle = (isset($style) && !empty($style) ) ? $style : '';
                                $html .= "<th {$thStyle} >{$thName['name']}</th>";
                            }
                        }
                        $html .= "</thead>";
                        $html .= "<tbody>";
                        for($i = 0; $i < $rows; $i++ ){
                            $html .= "<tr>";
                            for($j = 0; $j < count($headers); $j++ ){
                                $html .= '<td class="tg-cly1">
                                            <div class="line"></div>
                                        </td>';
                            }
                            $html .= "<tr>";
                        }
          $html .= '</tbody></table>';
          return $html;
    }

    function initTailDatatable(){
        $url = base_url('public/js/globalDatatable.js');
        return "<script src='{$url}'></script>";
    }

    function dataTablesInit($data){
        extract($data);
        $joinClause = $whereClause = "";
        $sql = "SELECT {$select} ";
        if( $from ){
            $sql .= " FROM {$from}";
        }

        if( !empty($join) ){
            foreach($join as $joinValue){
                if( $joinValue && count($joinValue) !== 3 ){
                    continue;
                }
                $joinClause .= " $joinValue[2] JOIN $joinValue[0] ON $joinValue[1] "; 
            }
            $sql .= $joinClause;
            
        }

        if( $where ){
            $whereClause = convertArrayToWhereClause($where);
            $sql .= " WHERE {$whereClause} ";
        }
        if( isset($searchColumn)  ){
            $searchAble = trim(convertArrayToSearchClause($searchColumn));
            $sql.= " AND ({$searchAble}) ";
            $totalFilteredRecords = get_instance()->db->query($sql)->num_rows();
        }

        $totalRecord = get_instance()->db->query($sql)->num_rows(); 

        if( isset($columns) && !empty($columns) ){
            $sql .= "ORDER BY {$columns[$request['column'][0]['column']]} {$columns[$request['column'][0]['dir']]}";
        }
        
        $sql .= " LIMIT {$request['start']}, {$request['length']}";
        
        $data = get_instance()->db->query($sql)->result();

        return [ 
            "draw" => intval($draw),
            "recordsTotal" => $totalRecord,
            "recordsFiltered" => $totalFilteredRecords??$totalRecord,
            "data" => $data
        ];
        
    }

    function convertArrayToSearchClause($search){
        $searchClause = "";
        $i = 1;
        foreach($search as $whereKey => $whereValue){
            $searchClause .= " {$whereKey} '{$whereValue}' ";
            if(  count($search) > $i  ){
                $searchClause .= " OR ";
            }
            $i++;
        } 
        return $searchClause;

    }

    function convertArrayToWhereClause($where){
        $whereClause = "";
        $i = 1;
        foreach($where as $whereKey => $whereValue){
            $whereClause .= " {$whereKey} '{$whereValue}' ";
            if(  count($where) > $i  ){
                $whereClause .= " AND ";
            }
            $i++;
        } 
        
        return $whereClause;
    }


    function datatableStyle($tableId){
        echo "table.dataTable th {
            border-right: 1px solid #e3eaef;
            border-left: 1px solid #e3eaef;
        }

        table.dataTable td {
            border-right: 1px solid #e3eaef;
            border-left: 1px solid #e3eaef;
            text-align: center;
            height: 25px;
        }
        table.dataTable td.child {
            text-align: justify;
        }
        table.dataTable {
            border-collapse: separate;
            empty-cells: hide;
        }
        .SerachDatatableFilter span{
            position: absolute;
            right: 0;
            z-index: 2;
            top: 0px;
            padding: 7px;
            background: transparent;
            color: black;
            cursor: pointer;

        }
        .SerachDatatableFilter input:focus{
            border: 1px solid #dbdbdb;
        }

        .SerachDatatableFilter input{
            padding-right: 28px;
            padding-left: 5px;

        }

        .form-group.has-search.position-relative.SerachDatatableFilter {
            margin-bottom: 2px;
        }

        #{$tableId}_filter{
            display: none !important;
        }

        .table thead th{
            vertical-align: top !important;
        }";
    }
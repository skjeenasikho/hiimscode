<?php 
namespace admin\diagnosticServices;

final class Menu{

    private const LI = [
        [
            'label' => 'Diagnostic Orders',
            'icon'  => '<i class="fa fa-flask" aria-hidden="true"></i>',
            'href'  => 'diagnosticServices/orders',
            'accessById' => [509, 2041, 1092],
            'accessByGroup' => [1, 2, 5]
        ]
    ];

    static function accessLi(){
        return self::LI;
    }

     static function showlistItem($params = []){
        $li = self::accessLi();
        $liItems = "";
        extract($params);
        foreach($li as $key => $value){
            if( (isset($id) && in_array($id, $value['accessById'])) || (isset($group_id) && in_array($group_id, $value['accessByGroup'])) ){
                $baseUrl = base_url($value['href']);
                $liItems .= "<li><a href='{$baseUrl}'>{$value['icon']} {$value['label']}</a></li>";
            }
        }
        return $liItems;
    }

}

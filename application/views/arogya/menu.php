<?php
namespace admin\arogya;
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
class Menu{

    static $byIds = [509, 111, 1970, 1094, 2041, 2021, 1092];
    static function parentMenu(){
        return [
            'icon' => '<i class="fa fa-rub" aria-hidden="true"></i>',
            'action' => "javascript:;",
            'controller' => 'arogya',
            'method'     => 'index',
            'text'       => 'Swadeshi Card',
            'groupIDs'   => [],
            'byIds'      => self::$byIds
        ];
    }

    static function createMenu(){
        return [
            [   

                'icon' => '<i class="fa fa-minus" aria-hidden="true"></i>',
                'action' => base_url('arogya'),
                'controller' => 'arogya',
                'method'     => 'index',
                'text'       => 'Branch Status & Rules',
                'groupIDs' => [],
                'byIds'      => self::$byIds
            ],
            [   

                'icon' => '<i class="fa fa-minus" aria-hidden="true"></i>',
                'action' => base_url('arogya/addCard'),
                'controller' => 'arogya',
                'method'     => 'addCard',
                'text'       => 'Add & Details',
                'groupIDs' => [],
                'byIds'      => self::$byIds
            ],
            [   

                'icon' => '<i class="fa fa-minus" aria-hidden="true"></i>',
                'action' => base_url('diagnosticServices/chandanLabList'),
                'controller' => 'diagnosticServices',
                'method'     => 'chandanLabList',
                'text'       => 'CL Branch Maped',
                'groupIDs' => [],
                'byIds'      => self::$byIds 
            ],
            [   

                'icon' => '<i class="fa fa-minus" aria-hidden="true"></i>',
                'action' => base_url('arogya/refferByPatient'),
                'controller' => 'arogya',
                'method'     => 'addCard',
                'text'       => 'Reffer By App',
                'groupIDs' => [],
                'byIds'      => self::$byIds
            ],
        ];
    }



    static function showMenu($param){
        $menuList = self::createMenu();
        $CI = &get_instance();
        $controller = $CI->router->fetch_class();
        $menuLi = "";
        $menuParent = self::parentMenu();

        $menuTreeOpen = 0;
        if($controller == 'arogya'){
            $menuTreeOpen = 1;
        }

        if(in_array($param['group_id'], $menuParent['groupIDs']) || in_array($param['id'], $menuParent['byIds']) ){
            $menuLi .= "<li class='treeview " . ($menuTreeOpen ? 'menu-open' : '') . "'>";
            $menuLi .= "<a href='{$menuParent['action']}'>{$menuParent['icon']} {$menuParent['text']} <i class='fa fa-angle-right'></i></a>
                        <ul class='treeview-menu' style='" . ($menuTreeOpen ? 'display:block;' : '') . "'>";
    
            if($menuList){
                foreach($menuList as $child){
                    if(in_array($param['group_id'], $child['groupIDs']) || in_array($param['id'], $child['byIds']) ){
                        $active = ($CI->router->fetch_class() == 'arogya' && $CI->router->fetch_method() == $child['method'] )? 'active': '';
                        $menuLi .= '<li class="' . $active . '"><a href="' . $child['action'] . '">' . $child['icon'] . ' ' . $child['text'] . '</a></li>';
                    }
                }
            }
            $menuLi .= "</ul></li>";
        }
        return $menuLi;
    }
}
<?php 

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class My_Model extends CI_Model
{
    private static $CI;
    
    function __construct(){
        parent::__construct();
        self::$CI =& get_instance();
        self::$CI->load->database();
	}

    static function add(  $table = null, $data = null )
    {
        if ( empty( $data ) || empty( $table ) ){
            return false;
        }
        self::$CI->db->insert( $table , $data);
        if(self::$CI->db->insert_id() > 0) {
            return self::$CI->db->insert_id();
        }
        else {
            return false;
        }
        
    }

    static function addInArray(  $table = null, $data = null )
    {
        if ( empty( $data ) || empty( $table ) ){
            return false;
        }
        self::$CI->db->insert_batch( $table , $data);
        if(self::$CI->db->insert_id() > 0) {
            return self::$CI->db->insert_id();
        }else {
            return false;
        }
        
    }


    static function edit(  $where = [], $table = null, $set = [] ){
        if ( empty( $where ) || empty( $table ) || !is_array( $set ) )
            return false;
        
        self::$CI->db->where($where)->update( $table, $set );
        if( self::$CI->db->affected_rows() > 0){
            return true;
        }
        return false;
        
    }



    static function delete( $field = null, $ids = [], $table  )
    {   
        if ( empty( $table ) || empty( $field ) || empty($ids) || !is_array($ids) ){
            return false;
        }
        self::$CI->db->where_in( $field, $ids )->delete( $table );
        if( self::$CI->db->affected_rows() > 0){
            return true;
        }
        return false;
    }

    public static function findWhere( $table, $where = [] , $multiRecord = true, $select = [] , $orderBy = ['id', 'ASC'] )
    {
        if( !empty( $select ) && is_array( $select ) )
        {
            self::$CI->db->select( $select );
        }
        self::$CI->db->where( $where );
        self::$CI->db->order_by( $orderBy[0], $orderBy[1] );
        $result = self::$CI->db->get( $table );
        if ( $result ){
            if ( $multiRecord ){
                return $result->result();
            }else{
                return $result->row();
            }
        }
        return false;
    }

    static function findWhereIn( $table, $field, $where_in_array )
    {
        self::$CI->db->where_in( $field, $where_in_array );
        $result = self::$CI->db->get( $table );
        if ( $result->num_rows() > 0 ){
            return $result->result();
        }else{
            return false;
        }
    }
    static function lastId()
    {
        return self::$CI->db->insert_id();
    }



    /*
    *
    *  Get all data with pagination
    *
    */
    static function limitedData( $table, $page, $per_page = 10, $count=false )
    {        
        self::$CI->db->order_by("id", "desc");
        self::$CI->db->from( $table );
        if( $count )
        {
            $data = self::$CI->db->get();
          //  echo self::$CI->db->last_query();
            return count( $data->result() );
        }
        else
        {   
            self::$CI->db->limit( $per_page, $page );
            $data = self::$CI->db->get();
           // echo self::$CI->db->last_query();
            if(count($data->result()) > 0)
            {
                return $data->result();
            } 
            else
            {
                return false;
            }
        }
    }


    static function fetchAll( $table, $where = [], $select = ['*'], $orderBy = [] )
    {
        if( empty( $table )  ){
            return false;
        }

        self::$CI->db->select( $select );    

        if( $where ){
            self::$CI->db->where( $where );    
        }
        if( $orderBy ){
            self::$CI->db->order_by( $orderBy[0], $orderBy[1] );
        }
        $data = self::$CI->db->get($table)->result();
        if(count($data) > 0) {
            return $data;
        }else{
            return false;
        } 
    }
    
    static function fetchOne( $table, $where = [], $select = '*' )
    {
        if( empty( $table )  ){
            return false;
        }

        self::$CI->db->select( $select );    

        if( $where ){
            self::$CI->db->where( $where );    
        }
        $data = self::$CI->db->get($table)->row();
        if($data) {
            return $data;
        }else{
            return false;
        } 
    }  


    public static function custom_query($query,$count=false,$format = 'object'){
        $sqlQuery = self::$CI->db->query($query);

        if ($format  == 'array') {
            if ($count) {
                return count( $sqlQuery->result() );
            }

            if( $res = $sqlQuery->result_array() ){
                return $res;
            }else{
                return false;
            }   

        }else{

            if ($count) {
                return count( $sqlQuery->result() );
            }
            
            if( $res = $sqlQuery->result() ){
                return $res;
            }else{
                return false;
            }
        }

    }  

    static function insertOrUpdateBatch($params){
        $table        = $params['table'];
        $insertColumn = $params['insertColumn'];
        $rows         = $params['data'];       

        if (empty($rows)) {
            return [
                'status' => false,
                'action' => 'empty_data'
            ];
        }
        $columns = implode(', ', $insertColumn);
        $singlePlaceholder = '(' . implode(', ', array_fill(0, count($insertColumn), '?')) . ')';
        $placeholders = implode(', ', array_fill(0, count($rows), $singlePlaceholder));
        $update = [];
        foreach ($insertColumn as $col) {
            $update[] = "{$col} = VALUES({$col})";
        }
        $updateSql = implode(', ', $update);
        $bindData = [];
        foreach ($rows as $row) {
            foreach ($row as $val) {
                $bindData[] = $val;
            }
        }
        $sql = "INSERT INTO {$table} ({$columns})
                VALUES {$placeholders}
                ON DUPLICATE KEY UPDATE {$updateSql}";
        $query = self::$CI->db->query($sql, $bindData);
        if (!$query) {
            return [
                'status' => false,
                'action' => 'failed',
                'error'  => self::$CI->db->error()
            ];
        }

        $affectedRows = self::$CI->db->affected_rows();
        $totalRows    = count($rows);
        if ($affectedRows > $totalRows) {
            return [
                'status'         => true,
                'action'         => 'insert_happened',
                'affected_rows'  => $affectedRows
            ];
        }
        return [
            'status'         => true,
            'action'         => 'only_update_or_no_change',
            'affected_rows'  => $affectedRows
        ];
    }


}
<?php
include_once(dirname(__FILE__) . '/pg_connection.php');
/*
 * User Class
 * This class is used for database related (connect, fetch, and insert) operations
 * @author    CodexWorld.com
 * @url       http://www.codexworld.com
 * @license   http://www.codexworld.com/license
 */
class User{
    // connection settings come from the TWITTERDB* env vars, see pg_connection.php
    private $userTbl    = "users";
    private $db;

    public function __construct(){
        if(!isset($this->db)){
            // Connect to the database
            try{
                $this->db = twitterDbConnect();
            }catch(PDOException $e){
                die("Failed to connect with PostgreSQL: " . $e->getMessage());
            }
        }
    }

    /*
     * Returns rows from the database based on the conditions
     * @param string name of the table
     * @param array select, where, order_by, limit and return_type conditions
     */
    public function getRows($conditions = array()){
        $sql = 'SELECT ';
        $sql .= array_key_exists("select",$conditions)?$conditions['select']:'*';
        $sql .= ' FROM '.$this->userTbl;
        $params = array();
        if(array_key_exists("where",$conditions)){
            $sql .= ' WHERE ';
            $i = 0;
            foreach($conditions['where'] as $key => $value){
                $pre = ($i > 0)?' AND ':'';
                // values are bound as parameters; column names come from the caller
                $sql .= $pre.$key." = :w".$i;
                $params[':w'.$i] = $value;
                $i++;
            }
        }

        if(array_key_exists("order_by",$conditions)){
            $sql .= ' ORDER BY '.$conditions['order_by'];
        }

        if(array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){
            $sql .= ' LIMIT '.(int)$conditions['limit'].' OFFSET '.(int)$conditions['start'];
        }elseif(!array_key_exists("start",$conditions) && array_key_exists("limit",$conditions)){
            $sql .= ' LIMIT '.(int)$conditions['limit'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(array_key_exists("return_type",$conditions) && $conditions['return_type'] != 'all'){
            switch($conditions['return_type']){
                case 'count':
                    $data = count($rows);
                    break;
                case 'single':
                    $data = !empty($rows)?$rows[0]:null;
                    break;
                default:
                    $data = '';
            }
        }else{
            if(count($rows) > 0){
                foreach($rows as $row){
                    $data[] = $row;
                }
            }
        }
        return !empty($data)?$data:false;
    }

    /*
     * Insert data into the database
     * @param string name of the table
     * @param array the data for inserting into the table
     * @return the new user_id, or false on failure
     */
    public function insert($data){
        if(!empty($data) && is_array($data)){
            $columns = '';
            $values  = '';
            $params  = array();
            $i = 0;
            if(!array_key_exists('created',$data)){
                $data['created'] = date("Y-m-d H:i:s");
            }
            if(!array_key_exists('modified',$data)){
                $data['modified'] = date("Y-m-d H:i:s");
            }
            foreach($data as $key=>$val){
                $pre = ($i > 0)?', ':'';
                $columns .= $pre.$key;
                $values  .= $pre.":v".$i;
                $params[':v'.$i] = $val;
                $i++;
            }
            $query = "INSERT INTO ".$this->userTbl." (".$columns.") VALUES (".$values.") RETURNING user_id";
            try{
                $stmt = $this->db->prepare($query);
                $stmt->execute($params);
                $insertId = $stmt->fetchColumn();
            }catch(PDOException $e){
                return false;
            }
            return $insertId?$insertId:false;
        }else{
            return false;
        }
    }
}

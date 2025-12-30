

<?php

class model{
	
	public $conn="";
	function __construct()
	{
		$this->conn=new mysqli('localhost','root','','vegefoods_db');
	}

		// Select logic-----

		function select($tbl){
	
		$sel="select * from $tbl";  // query generate
		$run=$this->conn->query($sel);    // query run of db
		while($fetch=$run->fetch_object())           // fetch all data which query generate
		{
			$arr[]=$fetch;
		}
		return $arr;
	}

		// Insert logic-----

		function insert($tbl,$arr){ //$arr=array("name"=>$name,"email"=>$email,"subject=>subject","comment"=>$comment);
		
		$key=array_keys($arr); // $key=array("name","email","subject","comment")
		$col=implode(",",$key); //  "name","email","comment"
		
		$value_arr=array_values($arr); // $value=array($name,$email,$subject,$comment)
		$value=implode("','",$value_arr); // demo,demo@gmail.com,it's available,hello
		
		// echo 
		$ins="insert into $tbl($col) values('$value')"; //'demo','demo@gmail.com','it's available','hello'
		$run=$this->conn->query($ins); // query run
		return $run;
		
	}	
				
// 	function select_where($tbl, $where)
// {
//     $sel = "SELECT * FROM $tbl WHERE 1=1";

//     foreach($where as $key => $value)
//     {
//         $sel .= " AND $key = '$value'";
//     }

//     $run = $this->conn->query($sel);
//     return $run;
// }

		// Select_where logic-----


	// Select_where logic-----
	function select_where($tbl,$where){

		$sel="select * from $tbl where 1=1";

		$col_arr=array_keys($where);
		$value_arr=array_values($where);
			
		$i=0;
		foreach($where as $w)
		{
			$sel.=" and $col_arr[$i]='$value_arr[$i]'";
			$i++;
		}
			
		$run=$this->conn->query($sel);
		return $run;
	}
		//$chk=$run->num_rows; // ans true or false;   // login
		/*
		while($fetch=$run->fetch_object())           // fetch all data which query generate
		{
			$arr[]=$fetch;
		}
		*/

		// Delete logic-----
	function delete($tbl,$where){

		$del="delete from $tbl where 1=1";
		$col_arr=array_keys($where);
		$value_arr=array_values($where);
		$i=0;

		foreach($where as $w)
		{
			$del.=" and $col_arr[$i]='$value_arr[$i]'";
			$i++;
		}
		
		$run=$this->conn->query($del);
		return $run;
	}

	// Update logic-----
	function update($tbl,$arr,$where){

		$upd="update $tbl set ";
		
		$col=array_keys($arr);
		$value=array_values($arr); 
		$j=0;
		$count=count($arr);

		foreach($arr as $d)
		{
			if($count==$j+1)
			{
				$upd.=" $col[$j]='$value[$j]'";
			}
			else
			{
				$upd.=" $col[$j]='$value[$j]',";
			}
			$j++; // FIX: increment always
		}

		$upd.=" where 1=1";

		$col_arr=array_keys($where);
		$value_arr=array_values($where);
		
		$i=0;

		foreach($where as $w)
		{
			$upd.=" and $col_arr[$i]='$value_arr[$i]'";
			$i++;
		}

		$run=$this->conn->query($upd);
		return $run;
		
	}
		
	}
	

?>
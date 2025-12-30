<?php

include_once('model.php');  

class control extends model{ 
	
	function __construct(){
	
		model::__construct();
		
		session_start();
		
		$url=$_SERVER['PATH_INFO']; //http://localhost/php/vegfoods%20website/
		
		
		switch($url)
		{
			case '/':
				include_once('index.php');
			break;
			
			case '/index':
				include_once('index.php');
			break;

			case '/shop':
				
				$cate_arr=$this->select('categories');
				
				if(isset($_REQUEST['submit']))
				{
					$cate_id=$_REQUEST['category_id'];
					$where=array('category_id'=>$cate_id ,'STATUS'=>"InStock");
					$res=$this->select_where('products',$where);
					while($fetch=$res->fetch_object())           // fetch all data which query generate
					{
						$prod_arr[]=$fetch;
					}
				}
				else
				{
					$where=array('STATUS'=>"InStock");
					$res=$this->select_where('products',$where);
					while($fetch=$res->fetch_object())           // fetch all data which query generate
					{
						$prod_arr[]=$fetch;
					}

					// $prod_arr=$this->select('products');
				}

				include_once('shop.php');
			break;
			
			// case '/all category':
			// 	$cate_arr=$this->select('categories');
			// 	$prod_arr=$this->select('products');
			// 	include_once('all category.php');
			// break;

			// case '/vegetable':
			// 	$cate_arr=$this->select('categories');
			// 	$prod_arr=$this->select('products');
			// 	include_once('vegetable.php');
			// break;

			// case '/fruit':
			// 	$cate_arr=$this->select('categories');
			// 	$prod_arr=$this->select('products');
			// 	include_once('fruit.php');
			// break;

			// case '/juice':
			// 	$cate_arr=$this->select('categories');
			// 	$prod_arr=$this->select('products');
			// 	include_once('juice.php');
			// break;

			// case '/dried':
			// 	$cate_arr=$this->select('categories');
			// 	$prod_arr=$this->select('products');
			// 	include_once('dried.php');
			// break;
			
				
			case '/wishlist':
				include_once('wishlist.php');
			break;
			
				
			case '/product-single':
				include_once('product-single.php');
			break;
			
				
			case '/cart':
				include_once('cart.php');
			break;
			
				
			case '/checkout':
				include_once('checkout.php');
			break;
			
				
			case '/wisslist':
				include_once('wisslist.php');
			break;
			
				
			case '/about':
				include_once('about.php');
			break;
			
			case '/blog':
				include_once('blog.php');
			break;
			
			case '/contact':

				if(isset($_REQUEST['submit']))
				{
					$name=$_REQUEST['name'];
					$email=$_REQUEST['email'];
					$subject=$_REQUEST['subject'];
					$message=$_REQUEST['message'];
					
					$arr=array("name"=>$name,"email"=>$email,"subject"=>$subject ,"message"=>$message);
					
					$run=$this->insert('contacts',$arr);
					if($run)
					{
						echo "Contact Submitted Success";
					}
					else
					{
						echo "NOT Success";
					}	
					
				}
				include_once('contact.php');
			break;

            case '/cart':

					if(isset($_REQUEST['submit']))
				{
					$name=$_REQUEST['customer_id'];
					$email=$_REQUEST['product_id'];
					$subject=$_REQUEST['quantity'];
					$message=$_REQUEST['added_at'];
					
					$arr=array("customer_id"=>$customer_id,"product_id"=>$product_id,"quantity"=>$quantity ,"added_at"=>$added_at);
					
					$run=$this->insert('cart',$arr);
					if($run)
					{
						echo " Submitted Success";
					}
					else
					{
						echo "NOT Success";
					}	
					
				}
				include_once('cart.php');
			break;

			case '/checkout':
				include_once('checkout.php');
			break;

			 case '/register':

				if(isset($_SESSION['customer_id']))
				{
					echo "<script>
					window.location='index';
					</script>";
				}
				else
				{

				if(isset($_REQUEST['submit']))
				{
					$name=$_REQUEST['name'];
					$email=$_REQUEST['email'];
					$phone=$_REQUEST['phone'];
					$address=$_REQUEST['address'];
					$password=md5($_REQUEST['password']);
					
					$arr=array("name"=>$name,"email"=>$email,"phone"=>$phone ,"address"=>$address,"password"=>$password);
					
					$run=$this->insert('customers',$arr);
					if($run)
					{
						echo "Register Submitted Success";
					}
					else
					{
						echo "NOT Success";
					}	
					
				}
				include_once('register.php');

				}
			break;

			case '/login':

				if(isset($_SESSION['customer_id']))
				{
					echo "<script>
					window.location='index';
					</script>";
				}
				else
				{

					if(isset($_REQUEST['submit']))
					{
						$email=$_REQUEST['email'];
						$password=md5($_REQUEST['password']);

						$where=array("email"=>$email,"password"=>$password); 
						$run=$this->select_where('customers',$where);
						$chk=$run->num_rows;

						if($chk==1)
						{
							$fetch=$run->fetch_object();
							//sassion_cerate
							$_SESSION['name']=$fetch->name;
							$_SESSION['customer_id'] = $fetch->customer_id;


							echo "<script>
							alert('Login Success');
							window.location='index';
							</script>";
						}
						else
						{
							echo "<script>
							alert('Login Failed');
							</script>";
						}
					}

					include_once('login.php');
				}
				break;				
			

			case '/cust_logout':
				// delete ssession
				unset($_SESSION['name']);
				unset($_SESSION['id']);
				echo "<script>
					alert('Logout Success');
					window.location='index';
					</script>";
			break;

				case '/profile':
                $where = array('name'=> $_SESSION['name']);
                $res = $this->select_where('customers', $where);
                $fetch = $res->fetch_object();
                include_once('profile.php');
                break;

			
			case '/edit_profile':

                if (isset($_REQUEST['edit_cust'])) {
                    $customer_id = $_REQUEST['edit_cust'];

                    $where = array('customer_id' => $customer_id);
                    $res = $this->select_where('customers', $where);

                    $fetch = $res->fetch_object();

                    if (isset($_REQUEST['save'])) {
                        $customer_id = $_REQUEST['edit_cust'];

                        $arr = array(
                            "name" => $_REQUEST['name'],
                            "email" => $_REQUEST['email'],
                            "phone" => $_REQUEST['phone'],
                            "address" => $_REQUEST['address']
                        );

                        $where = array("customer_id" => $customer_id);

                        $res = $this->update('customers', $arr, $where);

                        if ($res) {
                            echo "<script>
							alert('Profile Updated Successfully');
							window.location='profile';
						</script>";
                        }
                    }

                    include_once('edit_profile.php');
                    break;




                }


                include_once('edit_profile.php');
                break;

		}
	}
	
}

$obj=new control;
?>

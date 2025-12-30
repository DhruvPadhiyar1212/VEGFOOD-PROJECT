<?php

include_once('../vegfoods website/model.php');  

class control extends model{  
	
	function __construct(){
	
		model::__construct();	 

		session_start();
		
		$url=$_SERVER['PATH_INFO'];  
		
		switch($url)
		{
			/* ---------------- LOGIN ------------------ */
			case '/login':

				case '/admin-login':
				if(isset($_SESSION['id']))
				{
					echo "<script>
					window.location='dashboard';
					</script>";
				}
				else
				{

					if(isset($_REQUEST['submit']))
					{
						$email=$_REQUEST['email'];
						$password=$_REQUEST['password'];
						$enc_password=md5($password);

						$where=array("email"=>$email,"password"=>$enc_password); 
						$run=$this->select_where('admin_login',$where);
						$chk=$run->num_rows;

						if($chk==1)
						{

							// create cookie
							if(isset($_REQUEST['rem']))
							{
								setcookie('email',$email,time()+15);  //(365*24*60*60)
								setcookie('password',$password,time()+15); 
							}

							$fetch=$run->fetch_object();
							//sassion_cerate
							$_SESSION['email']=$fetch->email;
							$_SESSION['id']=$fetch->id;

							echo "<script>
							alert('Login Success');
							window.location='dashboard';
							</script>";
						}
						else
						{
							echo "<script>
							alert('Login Failed');
							</script>";
						}
					}

					include_once('index.php');

				}
				break;				
			


			case '/admin_logout':
				// delete ssession
				unset($_SESSION['email']);
				unset($_SESSION['id']);
				echo "<script>
					alert('Logout Success');
					window.location='login';
					</script>";
			break;

			/* ---------------- DASHBOARD ------------------ */
			case '/dashboard':
				include_once('dashboard.php');
			break;
			
			/* ---------------- ADD CATEGORIES ------------------ */
			case '/add_categories':

				if(isset($_REQUEST['submit']))
				{
					$category_name=$_REQUEST['category_name'];
					$description=$_REQUEST['description'];
					
					$category_image=$_FILES['category_image']['name'];
					if($_FILES['category_image']['size']>0)
					{
						
						$path="assets/images/categories/all categories/".$category_image;  // path where we upload img
						$dup_file1=$_FILES['category_image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1,$path); // move dupl image in path

						
					}
					
					$arr=array(
						"category_name"=>$category_name,
						"description"=>$description,
						"category_image"=>$category_image
					);
					
					$run=$this->insert('categories',$arr);
					if($run)
					{
						echo "categories Inserted Success";
					}
					else
					{
						echo "NOT Success";
					}
				}
				
				$cate_arr=$this->select('categories');
				include_once('add_categories.php');
			break;
			
			/* ---------------- VIEW CATEGORIES ------------------ */
			case '/categories':
				$cate_arr=$this->select('categories');
				include_once('categories.php');
			break;
			
			/* ---------------- ADD PRODUCTS ------------------ */
			case '/add_products':

				if(isset($_REQUEST['submit']))
				{
					$product_name=$_REQUEST['product_name'];
					$category_id=$_REQUEST['category_id'];
					$price=$_REQUEST['price'];
					$description=$_REQUEST['description'];

					$image=$_FILES['image']['name'];
					if($_FILES['image']['size']>0)
					{
						

						$path="assets/images/products/all categories/".$image;  // path where we upload img
						$dup_file1=$_FILES['image']['tmp_name']; // get duplicate file
						move_uploaded_file($dup_file1,$path); // move dupl image in path

						
					}
					
					$arr=array(
						"product_name"=>$product_name, 
						"category_id"=>$category_id,
						"price"=>$price,
						"description"=>$description,
						"image"=>$image
					);
					
					$run=$this->insert('products',$arr);
					if($run)
					{
						echo "products Inserted Success";
					}
					else
					{
						echo "Not Success";
					}
				}

				$cate_arr=$this->select('categories');
				include_once('add_products.php');
			break;
			
			/* ---------------- VIEW PRODUCTS ------------------ */
			case '/products':
				$prod_arr=$this->select('products');
				include_once('products.php');
			break;
				
			/* ---------------- CONTACTS ------------------ */
			case '/contacts':
				$cont_arr=$this->select('contacts');
				include_once('contacts.php');
			break;
			
			/* ---------------- CUSTOMERS ------------------ */
			case '/customers':
				$cust_arr=$this->select('customers');
				include_once('customers.php');
			break;
			
			/* ---------------- CART ------------------ */
			case '/cart':
				$cart_arr=$this->select('cart');
				include_once('cart.php');
			break;
			
			/* ---------------- ORDERS ------------------ */
			case '/orders':
				$ord_arr=$this->select('orders');
				include_once('orders.php');
			break;
			
			/* ---------------- FEEDBACK ------------------ */
			case '/feedback':
				$feed_arr=$this->select('feedback');
				include_once('feedback.php');
			break;

				case '/delete':
				if(isset($_REQUEST['del_contact']))
				{
					$contact_id=$_REQUEST['del_contact'];
					$where=array("contact_id"=>$contact_id);
					$res=$this->delete('contacts',$where);
					if($res){
						echo "<script>
						alert('Contact Delete Success');
						window.location='contacts';
						</script>";
					}
						
				}
				
				if(isset($_REQUEST['del_customer']))
				{
					
					$customer_id=$_REQUEST['del_customer'];
					$where=array("customer_id"=>$customer_id);
					
					//get delete image after delete
					$res=$this->select_where('customers',$where);
					$fetch=$res->fetch_object();
					// $del_img=$fetch->image;
					
					$res=$this->delete('customers',$where);
					if($res){
						echo "<script>
						alert('Customer Delete Success');
						window.location='customers';
						</script>";
					}
					// if($res){
						
					// 	unlink('../website/img/customer/'.$del_img);
					// 	echo "<script>
					// 	alert('Customers Delete Success');
					// 	window.location='customers';
					// 	</script>";
					// }
				}
				
				if(isset($_REQUEST['del_cate']))
				{
					$category_id=$_REQUEST['del_cate'];
					$where=array("category_id"=>$category_id);
					
					//get delete image after delete
					$res=$this->select_where('categories',$where);
					$fetch=$res->fetch_object();
					$category_image=$fetch->category_image;
					
					$res=$this->delete('categories',$where);
					if($res){
						
						unlink('assets/images/categories/all categories/'.$category_image);
						echo "<script>
						alert('Categories Delete Success');
						window.location='categories';
						</script>";
					}
				}
				
				if(isset($_REQUEST['del_prod']))
				{
					$product_id=$_REQUEST['del_prod'];
					$where=array("product_id"=>$product_id);
					
					//get delete image after delete
					$res=$this->select_where('products',$where);
					$fetch=$res->fetch_object();
					$image=$fetch->image;
					
					$res=$this->delete('products',$where);
					if($res){
						
						unlink('assets/images/products/all categories/'.$image);
						echo "<script>
						alert('Product Delete Success');
						window.location='products';
						</script>";
					}
				}
			break;

				case '/edit_cate':

                if(!isset($_SESSION['id']))
					header("location:login");

                $category_id = $_REQUEST['edit_cate'];
                $where = array("category_id"=>$category_id);
                $res = $this->select_where('categories',$where);
                $fetch = $res->fetch_object();
                $old_image = $fetch->category_image;

                if(isset($_REQUEST['update']))
                {
                    $category_name = $_REQUEST['category_name'];
                    $description = $_REQUEST['description'];

                    if($_FILES['category_image']['size'] > 0)
                    {
                        $image = $_FILES['category_image']['name'];
                        move_uploaded_file($_FILES['category_image']['tmp_name'],"assets/images/categories/all categories/".$image);
                        unlink("assets/images/categories/all categories/".$old_image);

                        $arr = array(
                            'category_name'=>$category_name,
                            'category_image'=>$category_image,
                            'description'=>$description
                        );
                    }
                    else
                    {
                        $arr = array(
                            'category_name'=>$category_name,
                           
                            'description'=>$description
                        );
                    }

                    if($this->update('categories',$arr,$where))
                        echo "<script>alert('Update product successfully');
                        window.location='categories';
                    </script>";
                }

                include_once('edit_cate.php');
            break;


			 case '/edit_prod':

                if(!isset($_SESSION['id']))
					header("location:login");

                $product_id = $_REQUEST['edit_prod'];
                $where = array("product_id"=>$product_id);
                $res = $this->select_where('products',$where);
                $fetch = $res->fetch_object();
                $old_image = $fetch->image;

                if(isset($_REQUEST['update']))
                {
                    $product_name = $_REQUEST['product_name'];
                    $price = $_REQUEST['price'];
                    $description = $_REQUEST['description'];

                    if($_FILES['image']['size'] > 0)
                    {
                        $image = $_FILES['image']['name'];
                        move_uploaded_file($_FILES['image']['tmp_name'],"assets/images/products/all categories/".$image);
                        unlink("assets/images/products/all categories/".$old_image);

                        $arr = array(
                            "product_name"=>$product_name,
                            "price"=>$price,
                            "description"=>$description,
                            "image"=>$image
                        );
                    }
                    else
                    {
                        $arr = array(
                            "product_name"=>$product_name,
                            "price"=>$price,
                            "description"=>$description
                        );
                    }

                    if($this->update('products',$arr,$where))
                        echo "<script>alert('Update product successfully');
                        window.location='products';
                    </script>";
                }

                include_once('edit_prod.php');
            break;

			
			case '/admin_status':
				if(isset($_REQUEST['status_customer']))
				{
					$customer_id=$_REQUEST['status_customer'];
					$where=array("customer_id"=>$customer_id);
					$res=$this->select_where('customers',$where);
					$fetch=$res->fetch_object();
					
					if($fetch->status=="Unblock")
					{
						$arr=array("status"=>"Block");
						$res=$this->update('customers',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status Block Success');
								window.location='customers';
								</script>";
						}
					}
					else
					{
						$arr=array("status"=>"Unblock");
						$res=$this->update('customers',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status Unblock Success');
								window.location='customers';
								</script>";
						}
					}
					
				}
				
				if(isset($_REQUEST['status_product']))
				{
					$product_id =$_REQUEST['status_product'];
					$where=array("product_id "=>$product_id );
					$res=$this->select_where('products',$where);
					$fetch=$res->fetch_object();
					
					if($fetch->STATUS=="InStock")
					{
						$arr=array("STATUS"=>"OutOfStock");
						$res=$this->update('products',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status OutofStock Success');
								window.location='products';
								</script>";
						}
					}
					else
					{
						$arr=array("STATUS"=>"InStock");
						$res=$this->update('products',$arr,$where);	
						if($res)
						{
							echo "<script>
								alert('Status InStock Success');
								window.location='products';
								</script>";
						}
					}
					
				}
				
			break;



			


		}
	}
}

$obj=new control;

?>

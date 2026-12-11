<?php declare(strict_types=1);
	class Router{
		private Controller $controller;
		private string $method = 'index';
		private array $param;
		private User $user;

		private function request(){
			$method = $_SERVER['REQUEST_METHOD'];
			array_shift($_GET);
			$getData = $this->cleanData($_GET) ?? [];
			$postData = [];
			if($method === 'POST'){
				if(isset($_POST['csrf']) && isset($_SESSION['csrf'])){
					if($_POST['csrf'] === $_SESSION['csrf']){
						$postData = $this->cleanData($_POST);
						unset($_SESSION['csrf']);
					}else{
						http_response_code(405);
						die("Method not allowed...");
					}					
				}else{
					http_response_code(405);
					die("Method not allowed...");
				}
			}
			$user = new User();
			return toObject(['user' => $user, 'method' => $method, 'getData' => $getData, 'postData' => $postData]);
		}

		private function cleanData(mixed $data){
			if(is_array($data)){
				$returnData = [];
				foreach($data as $key => $value){
					$value = $this->cleanData($value);
					$returnData[$key] = $value;
				}
				return $returnData;
			}
			htmlspecialchars($data);
			filter_var($data);
			return $data;
		}

		private function getURL(){
			$url = $_GET['url'] ?? 'home';
			$url = trim($url, '/');
			$url = explode('/', $url);
			return $url;
		}

		public function run(){
			$handler = $this->getURL();
			$controller = ucfirst($handler[0]);
			if(file_exists(ROOT."controllers/{$controller}.php")){
				unset($handler[0]);
				$handler = array_values($handler);
			}else{
				$controller = "Home";
			}

			include ROOT."controllers/{$controller}.php";
			$this->controller = new $controller();

			if(isset($handler[0])){
				if(method_exists($this->controller, strtolower($handler[0]))){
					$this->method = strtolower($handler[0]);
					unset($handler[0]);
				}else{
					$this->method = 'error';
					$this->param[] = 404;
					$this->param[] = '';
				}
			}
			
			if(!empty($handler)){
				array_push($this->param, array_values($handler));
				array_unshift($this->param, $this->request());
			}else{
				$this->param[] = $this->request();
			}

			return call_user_func_array([$this->controller, $this->method], $this->param);
		}
	}

	$router = new Router();
	$router->run();
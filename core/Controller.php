<?php
	class Controller{
		protected function render($request, $view, $data = []){
			// extract($request);
			extract($data);
			if(file_exists(ROOT."views/{$view}.view.php")){
				ob_start();
				include ROOT."views/{$view}.view.php";
				$content = ob_get_contents();
				ob_end_clean();
			}
			echo $content;
		}
		public function error($request, $errorCode = 404){
			http_response_code($errorCode);
			$this->render($request, 'error', ['errorCode' => $errorCode]);
		}

		public function permission($request, $requiredRole){
			if($requiredRole === 'All'){
				if($request->user->isUser){
					return $this->error($request, 400);
				}
			}else if($requiredRole === $request->user->user->role){
				return true;
			}
			return false;
		}
	}
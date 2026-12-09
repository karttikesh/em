<?php
	class Controller{
		protected function render($request, $view, $data = [], $layout = 'main'){
			echo $this->content($view, $data, $layout);
		}

		private function content($view, $data, $layout): ?string{
			extract($data);
			if(file_exists(ROOT."views/{$view}.view.php")){
				ob_start();
				include ROOT."views/{$view}.view.php";
				$content = ob_get_contents();
				ob_end_clean();
			}else{
				$content = '<p class="view-not-found">Alert: Veiws not found</p>';
			}

			if(file_exists(ROOT."views/layout/{$layout}.layout.php")){
				ob_start();
				include ROOT."views/layout/{$layout}.layout.php";
				$content = ob_get_contents();
				ob_end_clean();
			}else{
				$content = '<p style="color:red;">Alert: Layout not found</p><hr>'.$content;
			}
			return $content;
		}

		public function error($request, $errorCode = 404, $message = ''){
			http_response_code($errorCode);
			$context = [
				'errorCode' => $errorCode, 
				'message' => $message,
			];
			$this->render($request, 'error', $context, "");
			die();
		}

		public function permission($request, $requiredRole){
			if($requiredRole === $request->user->user->role){
				return true;
			}else if($requiredRole === 'guest' && ! $request->user->isUser){
				return true;
			}
			return $this->error($request, 403);
		}
	}
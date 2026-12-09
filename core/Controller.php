<?php
	class Controller{
		private string $layout = 'main';
		protected function render($request, string $view, array $data = []){
			echo $this->content($view, $data, $this->layout);
		}

		private function content(string $view, array $data, string $layout): ?string{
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
			}
			return $content;
		}

		public function setLayout(string $layout){
			$this->layout = $layout;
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
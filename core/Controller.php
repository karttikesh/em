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

		public function registerModel($model){
			if(file_exists(ROOT."models/{$model}.php")){
				include ROOT."models/{$model}.php";
				return new $model;
			}
		}

		public function error($request, $errorCode = 404, $message = ''){
			$this->layout = '';
			http_response_code($errorCode);
			$context = [
				'errorCode' => $errorCode, 
				'message' => $message,
			];
			$this->render($request, 'error', $context);
			die();
		}

		public function permission($request, $requiredRole = 'isUser'){
			return $request->user->$requiredRole;
		}
	}
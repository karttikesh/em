<?php declare(strict_types= 1);
	function prnt(mixed $data,String $filename, int $lineNumber, bool $exit = false, ?String $msg = null): void{
		$preStyle = 'style="width:100%;margin:1rem 0;padding:1rem;box-sizing:border-box;border-radius:0.5rem;background-color:#000;color:#0878d4;font-size:1rem;line-height:125%;"';
		echo "<pre $preStyle>";
		print_r($data);		
		if($msg !== null){
			echo '<br>'.$msg.'<br>';
		}
		echo "</pre>";
		echo "$filename Line number: $lineNumber <br><br>";
		if($exit){
			exit;
		}
	}

	function dd(mixed $data, String $filename, int $lineNumber, bool $exit = false, ?String $msg = null): void{
		$preStyle = 'style="width:100%;margin:1rem 0;padding:1rem;box-sizing:border-box;border-radius:0.5rem;background-color:#000;color:#d40808;font-size:1rem;line-height:125%;"';
		echo "<pre $preStyle>";
		var_dump($data);
		if($msg !== null){
			echo '<br>'.$msg.'<br> ';
		}
		echo "</pre>";
		echo "$filename Line number: $lineNumber <br><br>";
		if($exit){
			exit;
		}
	}

	function code(string $html,String $filename, int $lineNumber, bool $exit = false, ?String $msg = null): void{
		$preStyle = 'style="width:100%;margin:1rem 0;padding:1rem;box-sizing:border-box;border-radius:0.5rem;background-color:#000;color:#8b8e94;font-size:1rem;line-height:125%;"';
		echo "<pre $preStyle><code>";
		$html = str_replace(['<'], ['<span><</span>'], $html);
		echo $html;
		if($msg !== null){
			echo '<br>'.$msg.'<br>';
		}
		echo "</code></pre>";
		echo "$filename Line number: $lineNumber <br><br>";
		if($exit){
			exit;
		}
	}

	function toObject(?array $data): bool|stdClass{
		if(! is_array($data)){
			return false;
		}
		$object = new stdClass();
		foreach($data as $key => $value){
			if(is_array($value)){
				$value = toObject($value);
			}
			$object->$key = $value;
		}
		return $object;
	}

	function redirect(String $url = 'home'): void	{
		if(strtolower($url) == 'back'){
			$url = $_SERVER['HTTP_REFERER'] ?? 'home';
		}

		if(! str_contains($url, 'http')){
			$url = BASE_URL.$url;
		}
		echo '<script>location.href="'.$url.'"</script>';
	}

	function csrf(){
		$csrf = $_SESSION['csrf'] = bin2hex(random_bytes(16));
		return '<input type="hidden" name="csrf" value="'.$csrf.'">';
	}

	function alert(string $message, string $type = 'danger', int $for = 0){
		$_SESSION['alert'] = [$message, $type, $for];
	}

	function getAlert(): ?array{
		if(isset($_SESSION['alert']) && !empty($_SESSION['alert'])){
			$alert = $_SESSION['alert'];
			unset($_SESSION['alert']);
			return $alert;
		}
		return null;
	}

	function notice(string $message, string $type = 'danger'){
		$_SESSION['notice'][] = [$message, $type];
	}

	function getNotice(): ?array{
		if(isset($_SESSION['notice']) && !empty($_SESSION['notice'])){
			$notice = $_SESSION['notice'];
			unset($_SESSION['notice']);
			return $notice;
		}
		return null;
	}

	/*
	function encrypt(string $str, string $iv=ENC_IV, string $key=ENC_KEY): bool|string{
		return openssl_encrypt($str, ENC_CIPHER, $key, ENC_OPTIONS, $iv);
	}

	function decrypt(string $str, string $iv=ENC_IV, string $key=ENC_KEY): bool|string{
			return openssl_decrypt($str, ENC_CIPHER, $key, ENC_OPTIONS, $iv);
	}
	*/

	/*
	function email(string $to, string $subject, string $message, string $sender = 'Support Team', string $from = 'admin@kksinfotech.com', ?string $cc = null, ?string $bcc = null): bool{
		$body = file_get_contents(ROOT.'views/layout/components/email.view.php');
		$body = str_replace([
			'{{title}}',
			'{{Email Content}}',
			'{{From Email}}',
			'{{Sender}}'
		], [
			$subject,
			$message,
			$from,
			$sender
		], $body);

		// Always set content-type when sending HTML email
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

		// More headers
		$headers .= 'From: '. $from . "\r\n";
		if($cc !== null){
			$headers .= 'Cc: '. $cc . "\r\n";
		}
		if($bcc !== null){
			$headers .= 'Bcc: '. $bcc . "\r\n";
		}

		echo $body;
		die();

		if(mail($to, $subject, $body, $headers)){
			return true;
		}
		return false;
	}
	*/
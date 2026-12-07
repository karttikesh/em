<?php declare(strict_types=1);
  class View{
    private static $viewDir = DEFAULT_VIEW_DIR;
    public static function view(Request $request, string $name, array $data = []): ?string{
      extract($data);
      if(file_exists(static::$viewDir."{$name}.view.php")){        
        ob_start();
        include static::$viewDir."{$name}.view.php";
        $content = ob_get_contents();
        ob_end_clean();
      }else{
        $content = '<div class="text-center text-bold py-5 my-5">';
        $content .= "$name view not found";
        $content .= '</div>';
      }
      return $content;
    }

    public static function setViewDir(String $viewDir): void{
      self::$viewDir = $viewDir;
    }
  }
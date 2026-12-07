<?php declare(strict_types=1);
  class URL{
    public static array $url = [];
    public static function name(String $name, String $path): void{
      if(! array_key_exists($name, self::$url)){
        self::$url[$name] = $path;
      }
    }

    public static function getName(String $name, array $param = []): String{
      $path = self::$url[$name] ?? 'notFound';
      if(preg_match_all("/\{\w+\}/", $path, $matches)){
        foreach($matches[0] as $match){
          $key = str_replace(['{', '}'], ['', ''], $match);
          $replaceString = isset($param[$key]) ? (string) $param[$key] : '';
          $path = str_replace($match,  $replaceString, $path);
        }
      }
      return $path;      
    }
  }
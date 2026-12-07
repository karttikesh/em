<?php declare(strict_types=1);
class Session{
  public static function set(string $name, mixed $value): void{
    $_SESSION[$name] = $value;
  }

  public static function get(string $name, bool $delete = false): mixed{
    $data = $_SESSION[$name] ?? null;
    if($delete){
      self::delete($name);
    }
    return $data;
  }

  public static function delete(string $name): bool{
    if(isset($_SESSION[$name])){
      unset($_SESSION[$name]);
      return true;
    }
    return false;
  }
}

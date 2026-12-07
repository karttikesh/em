<?php declare(strict_types=1);
  class Forms{
    private String $body;    
    protected array $elements = [];
    private array $lastElement;
    private ?string $fieldsets = null;
    private ?string $label = null;
    public function create(String $action = "", String $method = 'post', String $classname = ""): Forms{
      $this->body = '
        <form action="'.$action.'" method="'.$method.'" class="'.$classname.'">
          <input type="hidden" name="csrf" value="'.$this->csrf().'" />
          {{form-body}}
        </form>
      ';
      return $this;
    }

    public function formId(string $id){
      preg_match("/method=\"(.*?)\"/", $this->body, $match);
      prnt($match, __FILE__, __LINE__, true);
    }

    public function encType(string $type){
      // Todo
    }

    public function onSubmit(string $action){
      // Todo
    }

    public function formAttributes(array $attributes){
      // Todo
    }

    public function fieldset(?string $legend = null, ?string $classname = null, ?string $id = null, ?string $onclick = null): static{  
      $classname = is_null($classname) ? '' : " class=\"$classname\"";
      $id = is_null($id) ? '' : " id=\"$id\"";
      $onclick = is_null($onclick) ? '' : " onclick=\"$onclick\"";

      $this->fieldsets = "<fieldset{$classname}{$id}{$onclick}>";
      $legend = is_null($legend) ? '' : "<legend>$legend</legend>\r\n";
      $this->fieldsets .= $legend;
      return $this;
    }

    public function addLegendClass(string $classname){
      $this->fieldsets = str_replace("<legend>", '<legend class="'.$classname.'">', $this->fieldsets);
      return $this;
    }

    public function pack(): static{
      if(!empty($this->elements)){        
        foreach($this->elements as $element){
          $this->fieldsets .= $element;
        }
        unset($this->elements);
        $this->fieldsets .= "</fieldset>";
      }
      return $this;
    }

    public function fields(string $field, ?string $name = null): static{
      $name ??= $field;
      [$inputElement, $tag] = (new Fields())->$field($name);
      $this->lastElement = [$tag, $name];
      $this->elements[$name] = $inputElement;
      return $this; 
    }

    public function label(string $labelName, ?string $for = null): static{
      $for = is_null($for) ? '' : " for=\"{$for}\"";
      $this->elements[$this->lastElement[1]] = '<label'.$for.'>'.$labelName.'</label>'."\r\n".$this->elements[$this->lastElement[1]];
      return $this;
    }

    public function div(
      ?string $classname = null,
      ?string $id = null,
      ?string $onclick = null,
    ): static{
      $classname = is_null($classname) ? '' : " class=\"$classname\"";
      $id = is_null($id) ? '' : " id=\"$id\"";
      $onclick = is_null($onclick) ? '' : " onclick=\"$onclick\"";
      $this->elements[$this->lastElement[1]] = "<div{$classname}{$id}{$onclick}>\r\n{$this->elements[$this->lastElement[1]]}\r\n</div>\r\n";
      return $this;
    }

    public function input(String $name, String $type='text'): Forms{
      $inputElement = '<input type="'.$type.'" name="'.$name.'" />'.PHP_EOL;
      $this->lastElement = ['input', $name];
      $this->elements[$name] = $inputElement;
      return $this;
    }    

    public function select(String $name, array $options): Forms{
      $printOption = '';
      foreach($options as $value => $option){
        $printOption .= '<option value="'.$value.'">'.$option.'</option>';
      }
      $selectElement = '
        <select name="'.$name.'">'.$printOption.'</select>
      ';
      $this->lastElement = ['select', $name];
      $this->elements[$name] = $selectElement;
      return $this;
    }

    public function textArea(String $name, int $row = 2): Forms{
      $textAreaElement = '
        <textarea name="'.$name.'" row="'.$row.'"></textarea>
      ';
      $this->lastElement = ['textarea', $name];
      $this->elements[$name] = $textAreaElement;
      return $this;
    }

    public function required(){
      return $this->addAttributes(['required' => 'required']);
    }

    public function selected(int|string $value){
      if(!empty($value)){
        $element = $this->elements[$this->lastElement[1]];
        $element = str_replace('selected', '', $element);
        $element = str_replace("value=\"$value\"", "value=\"$value\" selected", $element);
        $this->elements[$this->lastElement[1]] = $element;
      }
            
      return $this;
    }

    public function checked(int|string $value){
      // ToDo
    }

    public function autofocus(): Forms{
      return $this->addAttributes(['autofocus' => 'autofocus']);
    }

    public function autoCompleteOff(): Forms{
      return $this->addAttributes(['autocomplete' => 'off']);
    }

    public function value(int|string $value): Forms{
      $element = $this->elements[$this->lastElement[1]];
      if($this->lastElement[0] === 'textarea'){        
        $element = str_replace('</textarea>', "{$value}</textarea>", $element);
        $this->elements[$this->lastElement[1]] = $element;
        return $this;
      }else if($this->lastElement[0] === 'button'){
        // $element = str_replace('</button>', "{$value}</button>", $element);
        $element = preg_replace("/>(.*?)<\/button>/", ">{$value}</button>", $element);
        $this->elements[$this->lastElement[1]] = $element;
        return $this;
      }else if($this->lastElement[0] === 'select'){        
        return $this->selected($value);
      }
      return $this->addAttributes(['value' => $value]);
    }

    public function readOnly(){
      return $this->addAttributes(['readonly' => '']);
    }

    public function placeHolder($placeHolder): Forms{
      return $this->addAttributes(['placeholder' => $placeHolder]);
    }

    public function id(string $id): Forms{
      return $this->addAttributes(['id' => $id]);
    }

    public function addClass(array|String $className): Forms{
      if(is_array($className)){
        $className = implode(' ', $className);
      }
      return $this->addAttributes(['class' => $className]);
    }

    public function style(array $properties): Forms{
      $style = '';
      foreach($properties as $propertie => $value){
        $style .= "{$propertie}: {$value};";
      }
      return $this->addAttributes(['style' => $style]);
    }

    public function addAttributes(array $attributes){
      $printAttribute = '';
      foreach($attributes as $attribute => $value){
        if($attribute === 'readonly'){
          $printAttribute .= "$attribute ";
          continue;
        }
        $printAttribute .= $attribute.'="'.$value.'" ';
      }
      $printAttribute = trim($printAttribute);
      $element = $this->elements[$this->lastElement[1]];
      $element = preg_replace("/name=\"(.*?)\"/", "name=\"".$this->lastElement[1]."\" {$printAttribute}", $element);
      $this->elements[$this->lastElement[1]] = $element;
      return $this;
    }

    public function submit(String $type = 'submit', string $name = 'submit', string $tag = 'button'): Forms{
      if($tag === 'button'){
        $this->elements[$name] = '<button type="'.$type.'" name="'.$name.'">'.ucwords($name).'</button>';
      }else{
        $this->elements[$name] = '<input type="'.$type.'" $name="'.$name.'" />';
      }
      
      $this->lastElement = [$tag, $name];
      return $this;
    }

    public function help(string $message, $type = "dark"){
      $this->elements[$this->lastElement[1]] .= '<div class="text-'.$type.' ml-2 mb-1">'.$message.'</div>';
      return $this;
    }

    public function render(){
      $elements = $this->getElements();
      $this->body = str_replace('{{form-body}}', $elements, $this->body);
      return $this->body;
    }

    private function getElements(){
      $html = '';
      if($this->fieldsets !== null){
        $html .= $this->fieldsets;
      }
      if(!empty($this->elements)){
        foreach($this->elements as $element){
          $html .= $element;
        }
      }
      return $html;
    }

    public function captcha(){
      $inputElement = '<div class="captcha">
        <input type="text" name="captcha" placeholder="Enter captcha" />
        <div class="captcha-image">
          <img src="captcha" alt="Captcha" />
          <i class="fas fa-redo-alt" onclick="this.previousElementSibling.src=\'captcha\'" title="Regenerate captcha"></i>
        </div>
      </div>'.PHP_EOL;
      $this->lastElement = ['captcha', 'captcha'];
      $this->elements['captcha'] = $inputElement;
      return $this;
    }

    public static function csrf(): string{
      $csrf = random_bytes(16);
      $csrf = bin2hex($csrf);
      $_SESSION['CSRF'] = $csrf;
      return $csrf;
    }

    public static function csrfVerify(String $csrf): bool{
      if(isset($_SESSION['CSRF']) && $_SESSION['CSRF'] === $csrf){
        unset($_SESSION['CSRF']);
        return true;
      }
      return false;
    }

    public function old(string $name): static{
      if(isset($_SESSION['form'])){
        $form = $_SESSION['form'];
        return $this->value($form->$name ?? "");
      }
      return $this;
    }

    public function reset(): bool{
      if(isset($_SESSION['form'])){
        unset($_SESSION['form']);
      }
      return true;
    }
  }
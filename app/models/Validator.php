<?
class Validator
{
    private $errors = [];

    private $validators_list = ["required", "min", "max", "email", "match"];

    private $fieldname_ru = [
        "name" => "Имя",
        "email" => "Email",
        "password" => "Пароль",
        "password_confirmation" => "Подтверждение пароля",
    ];

    private $messages = [
        "required" => "Поле :fieldname: обязательно для заполнения",
        "min" => "Поле :fieldname: должно содержать минимум :rulevalue: символов",
        "max" => "Поле :fieldname: должно содержать максимум :rulevalue: символов",
        "email" => "Поле :fieldname: должно быть адресом электронной почты",
        "match" => "Поле :fieldname: должно совпадать с полем :rulevalue:",
    ];


    private $data = [];

    public function validate($data = [], $rules = []): static
    {
        $this->data = $data;
        foreach ($data as $key => $value) {
            if (in_array(needle: $key, haystack: array_keys(array: $rules))) {
                $this->checkAndValidate(field: [
                    'fieldname' => $key,
                    'value' => $value,
                    'rules' => $rules[$key],
                ]);
            }
        }

        return $this;
    }

    private function checkAndValidate($field): void
{
    foreach ($field['rules'] as $rule => $rule_value) {
        if (in_array(needle: $rule, haystack: $this->validators_list)) {
            if (!call_user_func_array(callback: [$this, $rule], args: [$field['value'], $rule_value])) {
                $this->addError(
                    fieldname: $field['fieldname'],
                    error: str_replace(
                        search: [':fieldname:', ':rulevalue:'],
                        replace: [$this->fieldname_ru[$field['fieldname']] ?? $field['fieldname'], $rule_value],
                        subject: $this->messages[$rule]
                    )
                );
            }
        }
    }
}

    private function addError($fieldname, $error): void
{
    $field_name_russian = $this->fieldname_ru[$fieldname] ?? $fieldname; 
    $errorMessage = str_replace(':fieldname:', $field_name_russian, $error);
    $this->errors[$fieldname][] = $errorMessage;
}

    public function getErrors()
    {
        return $this->errors;
    }

    public function addErrorManually($fieldname, $error): void
    {
        $this->errors[$fieldname][] = $error;
    }

    private function required($value, $rule_value): bool
    {
        return !empty($value);
    }

    private function min($value, $rule_value): bool
    {
        return len(str: $value) >= $rule_value;
    }

    private function max($value, $rule_value): bool
    {
        return len(str: $value) <= $rule_value;
    }

    private function email($value, $rule_value): mixed
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL);
    }

    private function match($value, $rule_value): mixed
    {
        return $value == $this->data[$rule_value];
    }

    public function listErrors($fieldname): string
    {
        $errors_list = "";
        if (isset($this->errors[$fieldname])) {
            $errors_list = "<div class='invalid-feedback d-block'><ul class='list-unstyled'>";
            foreach ($this->errors[$fieldname] as $error) {
                $errors_list .= "<li>$error</li>";
            }
            $errors_list .= "</ul></div>";
        }
        return $errors_list;
    }

}
?>
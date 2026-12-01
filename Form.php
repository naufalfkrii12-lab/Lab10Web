<?php
/**
 * Class library Form: membuat field dan menampilkan form HTML.
 * Tipe field: text, password, textarea, select, radio, checkbox, date, email.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $csrf = null;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * @param string $name    nama field (atribut name)
     * @param string $label   label yang ditampilkan
     * @param string $type    text|textarea|select|radio|checkbox|password|date|email
     * @param array  $options pilihan untuk select/radio/checkbox [value => label]
     * @param array  $attrs   opsional: required(bool), placeholder, maxlength, rows, default
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    /** Mengisi nilai awal/kembali field (mis. data lama saat validasi gagal). */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    /** Pesan kesalahan per field: ["nama_field" => "pesan"]. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    /** Token CSRF yang disisipkan sebagai hidden input. */
    public function setCsrf($token)
    {
        $this->csrf = $token;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function currentValue($field)
    {
        if ($field["type"] === "password") return "";
        $name = $field["name"];
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        if (isset($field["attrs"]["default"])) return $field["attrs"]["default"];
        return $field["type"] === "checkbox" ? [] : "";
    }

    private function isSelected($optionValue, $current)
    {
        foreach ((array)$current as $c) {
            if ((string)$c === (string)$optionValue) return true;
        }
        return false;
    }

    private function attrString($field, $withRequired = true)
    {
        $a = $field["attrs"];
        $out = "";
        if ($withRequired && !empty($a["required"])) $out .= " required";
        if (isset($a["placeholder"])) $out .= ' placeholder="' . $this->e($a["placeholder"]) . '"';
        if (isset($a["maxlength"]))   $out .= ' maxlength="' . (int)$a["maxlength"] . '"';
        return $out;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        if ($this->csrf !== null) {
            echo '<input type="hidden" name="csrf_token" value="' . $this->e($this->csrf) . '">';
        }
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name    = $this->e($field["name"]);
            $id      = "f_" . preg_replace('/[^a-zA-Z0-9_]/', '_', $field["name"]);
            $current = $this->currentValue($field);
            $isCheck = in_array($field["type"], ["radio", "checkbox"], true);
            $labelFor = $isCheck ? "" : ' for="' . $id . '"';

            echo '<tr><td><label' . $labelFor . '>' . $this->e($field["label"]);
            if (!empty($field["attrs"]["required"])) echo ' <span class="req">*</span>';
            echo '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $rows = isset($field["attrs"]["rows"]) ? (int)$field["attrs"]["rows"] : 4;
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="' . $rows . '"'
                        . $this->attrString($field) . '>' . $this->e($current) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '"'
                        . (!empty($field["attrs"]["required"]) ? ' required' : '') . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = $this->isSelected($v, $current) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isSelected($v, $current) ? ' checked' : '';
                        $req = !empty($field["attrs"]["required"]) ? ' required' : '';
                        echo '<label class="inline"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isSelected($v, $current) ? ' checked' : '';
                        echo '<label class="inline"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" id="' . $id . '" name="' . $name . '"'
                        . $this->attrString($field) . '>';
                    break;

                case "date":
                    echo '<input type="date" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e($current) . '"' . $this->attrString($field) . '>';
                    break;

                case "email":
                    echo '<input type="email" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e($current) . '"' . $this->attrString($field) . '>';
                    break;

                default:
                    echo '<input type="text" id="' . $id . '" name="' . $name . '" value="'
                        . $this->e($current) . '"' . $this->attrString($field) . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}


<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false,
        $default = ""
    ) {
        $allowed = [
            "text", "textarea", "select",
            "radio", "checkbox", "password", "date"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "default" => $default
        ];
    }

    private function e($value)
    {
        return htmlspecialchars(
            (string)$value,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) .
             '" method="POST">';

        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $default = $this->e($field["default"]);
            $required = $field["required"] ? " required" : "";

            echo '<tr><td>';
            echo '<label>' . $this->e($field["label"]) . '</label>';
            echo '</td><td>';

            switch ($field["type"]) {

                case "textarea":
                    echo '<textarea name="' . $name .
                         '" rows="4"' . $required . '>' .
                         $default . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' .
                         $required . '>';

                    foreach ($field["options"] as $v => $label) {
                        $selected = ($v == $field["default"])
                            ? " selected" : "";

                        echo '<option value="' . $this->e($v) .
                             '"' . $selected . '>' .
                             $this->e($label) . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label>';
                        echo '<input type="radio" name="' . $name .
                             '" value="' . $this->e($v) . '"' .
                             $required . '>';
                        echo $this->e($label);
                        echo '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label>';
                        echo '<input type="checkbox" name="' . $name .
                             '[]" value="' . $this->e($v) . '">';
                        echo $this->e($label);
                        echo '</label> ';
                    }
                    break;

                default:
                    echo '<input type="' . $this->e($field["type"]) .
                         '" name="' . $name .
                         '" value="' . $default . '"' .
                         $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2">';
        echo '<button type="submit">' .
             $this->e($this->submit) . '</button>';
        echo '</td></tr>';

        echo '</table>';
        echo '</form>';
    }
}
?>

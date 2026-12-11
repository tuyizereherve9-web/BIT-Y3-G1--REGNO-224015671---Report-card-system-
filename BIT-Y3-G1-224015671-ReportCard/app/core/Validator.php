<?php
// Server-side validation. Collects one error message per field.
class Validator {
    private $errors = [];

    private function fail($field, $message) {
        if (!isset($this->errors[$field])) { $this->errors[$field] = $message; }
    }

    public function required($field, $value, $label) {
        if (trim((string)$value) === '') { $this->fail($field, $label . ' is required.'); }
        return $this;
    }

    public function length($field, $value, $label, $min, $max) {
        $len = strlen(trim((string)$value));
        if ($value !== '' && ($len < $min || $len > $max)) {
            $this->fail($field, $label . ' must be between ' . $min . ' and ' . $max . ' characters.');
        }
        return $this;
    }

    public function email($field, $value, $label = 'Email') {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail($field, 'Enter a valid email address.');
        }
        return $this;
    }

    public function pattern($field, $value, $regex, $message) {
        if ($value !== '' && !preg_match($regex, $value)) { $this->fail($field, $message); }
        return $this;
    }

    public function range($field, $value, $label, $min, $max) {
        if ($value !== '' && (!is_numeric($value) || $value < $min || $value > $max)) {
            $this->fail($field, $label . ' must be a number from ' . $min . ' to ' . $max . '.');
        }
        return $this;
    }

    public function inList($field, $value, $list, $label) {
        if (!in_array($value, $list, true)) { $this->fail($field, 'Choose a valid ' . $label . '.'); }
        return $this;
    }

    public function matches($field, $a, $b, $message) {
        if ($a !== $b) { $this->fail($field, $message); }
        return $this;
    }

    public function addError($field, $message) { $this->fail($field, $message); return $this; }
    public function fails() { return count($this->errors) > 0; }
    public function errors() { return $this->errors; }
}

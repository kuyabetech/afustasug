<?php
// =====================================================
// AFUSTA SUG PORTAL - Validation Rules
// =====================================================

class Validator {
    private $errors = [];
    private $data = [];
    
    public function __construct($data) {
        $this->data = $data;
    }
    
    /**
     * Validate required fields
     */
    public function required($fields) {
        foreach ((array)$fields as $field) {
            if (empty($this->data[$field])) {
                $this->errors[$field][] = ucfirst($field) . ' is required';
            }
        }
        return $this;
    }
    
    /**
     * Validate email
     */
    public function email($field) {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Invalid email address';
        }
        return $this;
    }
    
    /**
     * Validate min length
     */
    public function minLength($field, $length) {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field][] = ucfirst($field) . ' must be at least ' . $length . ' characters';
        }
        return $this;
    }
    
    /**
     * Validate max length
     */
    public function maxLength($field, $length) {
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field][] = ucfirst($field) . ' must not exceed ' . $length . ' characters';
        }
        return $this;
    }
    
    /**
     * Validate numeric
     */
    public function numeric($field) {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field][] = ucfirst($field) . ' must be a number';
        }
        return $this;
    }
    
    /**
     * Validate phone number
     */
    public function phone($field) {
        if (!empty($this->data[$field]) && !preg_match('/^[0-9]{10,15}$/', $this->data[$field])) {
            $this->errors[$field][] = 'Invalid phone number';
        }
        return $this;
    }
    
    /**
     * Validate file
     */
    public function file($field, $types = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $types)) {
                $this->errors[$field][] = 'File type not allowed. Allowed: ' . implode(', ', $types);
            }
            if ($_FILES[$field]['size'] > $maxSize) {
                $this->errors[$field][] = 'File too large. Max: ' . ($maxSize / 1048576) . 'MB';
            }
        }
        return $this;
    }
    
    /**
     * Validate date
     */
    public function date($field, $format = 'Y-m-d') {
        if (!empty($this->data[$field])) {
            $date = DateTime::createFromFormat($format, $this->data[$field]);
            if (!$date || $date->format($format) !== $this->data[$field]) {
                $this->errors[$field][] = 'Invalid date format';
            }
        }
        return $this;
    }
    
    /**
     * Check if valid
     */
    public function isValid() {
        return empty($this->errors);
    }
    
    /**
     * Get errors
     */
    public function getErrors() {
        return $this->errors;
    }
    
    /**
     * Get first error
     */
    public function getFirstError($field = null) {
        if ($field) {
            return isset($this->errors[$field]) ? $this->errors[$field][0] : null;
        }
        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0];
        }
        return null;
    }
    
    /**
     * Get validated data
     */
    public function getData() {
        return $this->data;
    }
}
?>
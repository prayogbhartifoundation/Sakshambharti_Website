<?php
// includes/india_geo.php - Comprehensive India States, Cities, PIN Code & Phone Validation

global $INDIA_GEO_DATA;
if (!isset($INDIA_GEO_DATA)) {
    $geo_file = __DIR__ . '/india_geo_data.json';
    if (file_exists($geo_file)) {
        $INDIA_GEO_DATA = json_decode(file_get_contents($geo_file), true);
    } else {
        $INDIA_GEO_DATA = [];
    }
}

/**
 * Validate an Indian Phone Number (Mobile: 10 digits starting with 6,7,8,9, with optional +91 prefix)
 * Returns array: ['valid' => bool, 'normalized' => string, 'error' => string]
 */
function sb_validate_indian_phone($phone) {
    $p = trim($phone ?? '');
    if (empty($p)) {
        return ['valid' => false, 'normalized' => '', 'error' => 'Phone number is required.'];
    }
    // Remove spaces, hyphens, parentheses
    $clean = preg_replace('/[\s\-\(\)]/', '', $p);
    
    // Normalize prefix
    if (preg_match('/^\+91([6-9]\d{9})$/', $clean, $m)) {
        $clean = '+91' . $m[1];
    } elseif (preg_match('/^91([6-9]\d{9})$/', $clean, $m)) {
        $clean = '+91' . $m[1];
    } elseif (preg_match('/^0([6-9]\d{9})$/', $clean, $m)) {
        $clean = '+91' . $m[1];
    } elseif (preg_match('/^([6-9]\d{9})$/', $clean, $m)) {
        $clean = '+91' . $m[1];
    } else {
        return [
            'valid' => false,
            'normalized' => $p,
            'error' => 'Please enter a valid 10-digit Indian mobile number (e.g. +91 9876543210).'
        ];
    }
    
    return [
        'valid' => true,
        'normalized' => $clean,
        'formatted' => substr($clean, 0, 3) . ' ' . substr($clean, 3),
        'error' => ''
    ];
}

/**
 * Validate an Email Address with strict format and domain check
 */
function sb_validate_email_strict($email, $required = true) {
    $e = trim($email ?? '');
    if (empty($e)) {
        if ($required) {
            return ['valid' => false, 'error' => 'Email address is required.'];
        }
        return ['valid' => true, 'error' => ''];
    }
    
    // Strict RFC pattern check
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $e)) {
        return ['valid' => false, 'error' => 'Please enter a valid email address (e.g. name@example.com).'];
    }
    
    if (!filter_var($e, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'error' => 'Invalid email address format.'];
    }
    
    // Reject common test / garbage emails
    $parts = explode('@', $e);
    $domain = $parts[1] ?? '';
    if (!strpos($domain, '.')) {
        return ['valid' => false, 'error' => 'Email domain must contain a valid extension (e.g. .com, .org, .in).'];
    }
    
    return ['valid' => true, 'error' => ''];
}

/**
 * Detect Indian State by PIN Code (6 digits)
 */
function sb_detect_state_by_pincode($pincode) {
    global $INDIA_GEO_DATA;
    $pin = trim($pincode ?? '');
    if (!preg_match('/^[1-9]\d{5}$/', $pin)) {
        return null;
    }
    
    // Check 3-digit prefixes first for specific UTs / states
    $pre3 = substr($pin, 0, 3);
    foreach ($INDIA_GEO_DATA as $state => $info) {
        foreach ($info['prefixes'] as $prefix) {
            if (strlen($prefix) === 3 && $prefix === $pre3) {
                return $state;
            }
        }
    }
    
    // Check 2-digit prefixes
    $pre2 = substr($pin, 0, 2);
    foreach ($INDIA_GEO_DATA as $state => $info) {
        foreach ($info['prefixes'] as $prefix) {
            if (strlen($prefix) === 2 && $prefix === $pre2) {
                return $state;
            }
        }
    }
    
    return null;
}

/**
 * Validate an Indian PIN Code (6 digits) against an optional State
 */
function sb_validate_indian_pincode($pincode, $state = null) {
    global $INDIA_GEO_DATA;
    $pin = trim($pincode ?? '');
    
    if (empty($pin)) {
        return ['valid' => false, 'error' => 'PIN code is required.'];
    }
    
    if (!preg_match('/^[1-9]\d{5}$/', $pin)) {
        return ['valid' => false, 'error' => 'PIN code must be a valid 6-digit number starting with 1-9.'];
    }
    
    $detected_state = sb_detect_state_by_pincode($pin);
    
    if (!empty($state)) {
        $state = trim($state);
        if (isset($INDIA_GEO_DATA[$state])) {
            $matched = false;
            $pre2 = substr($pin, 0, 2);
            $pre3 = substr($pin, 0, 3);
            
            foreach ($INDIA_GEO_DATA[$state]['prefixes'] as $pfx) {
                if ($pfx === $pre3 || $pfx === $pre2) {
                    $matched = true;
                    break;
                }
            }
            
            if (!$matched) {
                $msg = "PIN code {$pin} does not match the selected state ({$state})";
                if ($detected_state) {
                    $msg .= " (it belongs to {$detected_state})";
                }
                $msg .= ".";
                return ['valid' => false, 'error' => $msg, 'detected_state' => $detected_state];
            }
        }
    }
    
    return [
        'valid' => true,
        'pincode' => $pin,
        'detected_state' => $detected_state,
        'error' => ''
    ];
}
?>

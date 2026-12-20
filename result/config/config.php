<?php

// Escape a value for HTML output.
function e($value){
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Keep only digits; roll and madrasah code are numbers. Leading zeros are ignored.
function clean_number($value){
  $value = trim((string) $value);
  return ctype_digit($value) ? $value : '';
}

// Get one student's result row once, by roll.
function result_row(){
  global $conn, $roll;
  static $row = null;
  static $loaded = false;

  if (!$loaded) {
    $loaded = true;
    if ($roll !== '') {
      $stmt = $conn->prepare('SELECT * FROM takmil_1442 WHERE CAST(`roll` AS UNSIGNED) = ? LIMIT 1');
      $stmt->bind_param('s', $roll);
      $stmt->execute();
      $row = $stmt->get_result()->fetch_assoc();
      $stmt->close();
    }
  }
  return $row;
}

// Get Result (escaped for HTML)
function result_data($col_name){
  $row = result_row();
  if ($row && array_key_exists($col_name, $row)) {
    return e($row[$col_name]);
  }
  return 'N/A';
}

// Divison
function division($division){
  if($division == 'Star'){
    return 'মুমতায';
  }elseif($division == '1st'){
    return 'জায়্যিদ জিদ্দান';
  }elseif($division == '2nd'){
    return 'জায়্যিদ';
  }elseif($division == '3rd'){
    return 'মাকবূল';
  }else{
    return 'রাসিব';
  }
}

// variable
$site_title = 'আল-হাইআতুল উলয়া লিল-জামি‘আতিল কওমিয়া বাংলাদেশ';
$result_titile = 'দাওরায়ে হাদীস (তাকমীল) পরীক্ষার ফলাফল';
$result_year = '১৪৪২ হিজরী/১৪২৭ বঙ্গাব্দ/২০২১ ঈসাব্দ';
$template_titile = $result_titile.$result_year;

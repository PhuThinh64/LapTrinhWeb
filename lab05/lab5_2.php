<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Lab5_1</title>
</head>

<body>
<?php
// Helper to safely show output
function h($v) {
	if (is_array($v)) return htmlspecialchars(json_encode($v, JSON_UNESCAPED_UNICODE));
	return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

echo "REQUEST:";
print_r($_REQUEST);
echo "<hr>POST<br>";
print_r($_POST);

// If form submitted we can prepare some result display variables
// identify posted data and which form submitted
$posted = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : [];
$formId = isset($posted['form']) ? (string)$posted['form'] : null;

// result and errors
$result = [];
$errors = [];
if ($formId) {
	if ($formId === '1') {
		// simple validation for form 1: require x,y,z
		$x = isset($posted['x']) ? trim($posted['x']) : '';
		$y = isset($posted['y']) ? trim($posted['y']) : '';
		$z = isset($posted['z']) ? trim($posted['z']) : '';
		if ($x === '') $errors[] = 'Form1: x is required';
		if ($y === '') $errors[] = 'Form1: y is required';
		if ($z === '') $errors[] = 'Form1: z is required';
		$result = ['x' => $x, 'y' => $y, 'z' => $z];
	} elseif ($formId === '2') {
		// form 2: x is array
		$xarr = isset($posted['x']) && is_array($posted['x']) ? $posted['x'] : [];
		$y2 = isset($posted['y']) ? trim($posted['y']) : '';
		if (count($xarr) < 2) $errors[] = 'Form2: two x values expected';
		if ($y2 === '') $errors[] = 'Form2: y is required';
		$result = ['x' => $xarr, 'y' => $y2];
	} elseif ($formId === '3') {
		$ten = isset($posted['ten']) ? trim($posted['ten']) : '';
		$gt = isset($posted['gt']) ? $posted['gt'] : null;
		$st = isset($posted['st']) && is_array($posted['st']) ? $posted['st'] : [];
		if ($ten === '') $errors[] = 'Form3: tên is required';
		if ($gt === null) $errors[] = 'Form3: giới tính required';
		$result = ['ten' => $ten, 'gt' => $gt, 'st' => $st];
	}
}

?><hr>
<?php if ($formId): ?>
	<div style="border:1px solid #888;padding:10px;margin:10px 0;background:#f8f8f8">
		<strong>Form submitted:</strong> <?php echo h($formId); ?><br>
		<?php if (!empty($errors)): ?>
			<div style="color:#800">
				<strong>Errors:</strong>
				<ul>
				<?php foreach($errors as $e): ?>
					<li><?php echo h($e) ?></li>
				<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<div style="color:#060">
			<strong>Sanitized result:</strong>
			<pre><?php echo h($result) ?></pre>
		</div>
	</div>
<?php endif; ?>
<a href="lab5_2.php?x=1&y=2&z=3">Link 1</a><br>
<a href="lab5_2.php?x[]=1&x[]=2&y=3">Link 2</a><br>
<a href="lab5_2.php?mod=product&ac=detail&id=1">Link 3</a><br>
<a href="lab5_2.php?mod=product&ac=list&name=a&page=2">Link 4</a><br>
<hr>
<fieldset>
<legend>Form 1</legend>
<form action="lab5_2.php" method="post">
	<input type="hidden" name="form" value="1">
Nhập x:<input type="text" name="x" value="<?php echo isset($posted['x']) ? h($posted['x']) : '1' ?>"><br>
Nhập y:<input type="text" name="y" value="<?php echo isset($posted['y']) ? h($posted['y']) : '2' ?>"><br>
Nhập z:<input type="text" name="z" value="<?php echo isset($posted['z']) ? h($posted['z']) : '3' ?>"><br>
<input type="submit" >
</form>
</fieldset>

<fieldset>
<legend>Form 2</legend>
<form action="lab5_2.php" method="post">
	<input type="hidden" name="form" value="2">
Nhập x1:<input type="text" name="x[]" value="<?php echo isset($posted['x'][0]) ? h($posted['x'][0]) : '1' ?>"><br>
Nhập x2:<input type="text" name="x[]" value="<?php echo isset($posted['x'][1]) ? h($posted['x'][1]) : '2' ?>"><br>
Nhập y:<input type="text" name="y" value="<?php echo isset($posted['y']) ? h($posted['y']) : '3' ?>"><br>
<input type="submit" >
</form>
</fieldset>

<fieldset>
<legend>Form 3</legend>
<form action="lab5_2.php" method="post">
	<input type="hidden" name="form" value="3">
Nhập tên:<input type="text" name="ten" value="<?php echo isset($posted['ten']) ? h($posted['ten']) : '' ?>"><br>
giới tính:
	<input type="radio" name="gt" value="1" <?php echo (isset($posted['gt']) && (string)$posted['gt']==='1') ? 'checked' : '' ?>>Nam
	<input type="radio" name="gt" value="0" <?php echo (isset($posted['gt']) && (string)$posted['gt']==='0') ? 'checked' : '' ?>>Nữ<br>
Sở Thích:
	<input type="checkbox" name="st[]" value="tt" <?php echo (isset($posted['st']) && in_array('tt', $posted['st'])) ? 'checked' : '' ?>>Thể Thao
	<input type="checkbox" name="st[]" value="dl" <?php echo (isset($posted['st']) && in_array('dl', $posted['st'])) ? 'checked' : '' ?>>Du Lịch
	<input type="checkbox" name="st[]" value="game" <?php echo (isset($posted['st']) && in_array('game', $posted['st'])) ? 'checked' : '' ?>>Game<br>
<input type="submit" >
</form>
</fieldset>
</body>
</html>
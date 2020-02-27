var inter;
var x = 0;

function Reset() {
	$('#p_v').val(0);
	$('#a_v').val(0);
	$('#p_b').val(0);
	$('#a_b').val(0);
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'create';
	$.post(url, { ring: myText, action: action }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function showLuta(ring) {
	inter = setInterval(function () {
		var myText = ring;
		var url = 'test.php';
		$.post(url, { ring: myText }, function (data) {
			$('#txtHint').html(data);
		}).fail(function (jqXHR) {
			alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
		});
	}, 1000);
}

function Start() {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'start';
	$.post(url, { ring: myText, action: action }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Pause() {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'pause';
	$.post(url, { ring: myText, action: action }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function change_screen(cat) {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'botao.php';
	$.post(url, { ring: myText, cat: cat }, function (data) {
		$('#functions').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Form() {
	var j_a = $('#a').val();
	var j_b = $('#b').val();
	var j_c = $('#c').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_form';
	$.post(url, { ring: myText, action: action, j_a: j_a, j_b: j_b, j_c: j_c }, function (data) {
		$('#txtHint').html(data);
		$('#a').val('0');
		$('#b').val('0');
		$('#c').val('0');
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Arm() {
	var j_a = $('#a').val();
	var j_b = $('#b').val();
	var j_c = $('#c').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_arm';
	$.post(url, { ring: myText, action: action, j_a: j_a, j_b: j_b, j_c: j_c }, function (data) {
		$('#txtHint').html(data);
		$('#a').val('0');
		$('#b').val('0');
		$('#c').val('0');
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Mais_spa(id_input) {
	var input = $(id_input);
	var aux = input.val();
	aux++;
	input.val(aux);
	var p_v = $('#p_v').val();
	var a_v = $('#a_v').val();
	var p_b = $('#p_b').val();
	var a_b = $('#a_b').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_spa';
	$.post(url, { ring: myText, action: action, p_v: p_v, a_v: a_v, p_b: p_b, a_b: a_b }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Menos_spa(id_input) {
	var input = $(id_input);
	var aux = input.val();
	aux--;
	input.val(aux);
	var p_v = $('#p_v').val();
	var a_v = $('#a_v').val();
	var p_b = $('#p_b').val();
	var a_b = $('#a_b').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_spa';
	$.post(url, { ring: myText, action: action, p_v: p_v, a_v: a_v, p_b: p_b, a_b: a_b }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Troca_spa() {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'troca_spa';
	$.post(url, { ring: myText, action: action }, function (data) {
		$('#txtHint').html(data);
		$('#p_b').val(0);
		$('#a_b').val(0);
		$('#p_v').val(0);
		$('#a_v').val(0);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Mais_com(id_input) {
	var input = $(id_input);
	var aux = input.val();
	aux++;
	input.val(aux);
	var p_v = $('#p_v').val();
	var a_v = $('#a_v').val();
	var p_b = $('#p_b').val();
	var a_b = $('#a_b').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_com';
	$.post(url, { ring: myText, action: action, p_v: p_v, a_v: a_v, p_b: p_b, a_b: a_b }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Menos_com(id_input) {
	var input = $(id_input);
	var aux = input.val();
	aux--;
	input.val(aux);
	var p_v = $('#p_v').val();
	var a_v = $('#a_v').val();
	var p_b = $('#p_b').val();
	var a_b = $('#a_b').val();
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'save_com';
	$.post(url, { ring: myText, action: action, p_v: p_v, a_v: a_v, p_b: p_b, a_b: a_b }, function (data) {
		$('#txtHint').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Troca_com() {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		rings.push($(this).val());
	});
	var myText = rings.join(', ');
	var url = 'test.php';
	var action = 'troca_com';
	$.post(url, { ring: myText, action: action }, function (data) {
		$('#txtHint').html(data);
		$('#p_b').val(0);
		$('#a_b').val(0);
		$('#p_v').val(0);
		$('#a_v').val(0);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Nota(id_input, value) {
	$(id_input).val(value);
}
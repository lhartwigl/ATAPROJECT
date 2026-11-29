var inter = null;

function getSelectedRing() {
	var rings = [];
	$.each($('#ring option:selected'), function () {
		var val = $(this).val();
		if (val !== '') {
			rings.push(val);
		}
	});
	return rings.join(', ');
}

function postPlacar(payload, onSuccess) {
	var ring = payload.ring !== undefined ? payload.ring : getSelectedRing();
	if (!ring || ring === '0') {
		alert('Selecione um ringue primeiro.');
		return;
	}
	payload.ring = ring;
	$.post('test.php', payload, function (data) {
		$('#txtHint').html(data);
		if (typeof onSuccess === 'function') {
			onSuccess(data);
		}
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Reset() {
	$('#p_v').val(0);
	$('#a_v').val(0);
	$('#p_b').val(0);
	$('#a_b').val(0);
	postPlacar({ action: 'create' });
}

function showLuta(ring) {
	if (inter !== null) {
		clearInterval(inter);
		inter = null;
	}
	if (!ring || ring === '0') {
		$('#txtHint').html('Selecione um ringue para visualizar o placar...');
		return;
	}

	var fetchPlacar = function () {
		$.post('test.php', { ring: ring }, function (data) {
			$('#txtHint').html(data);
		}).fail(function (jqXHR) {
			alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
		});
	};

	fetchPlacar();
	inter = setInterval(fetchPlacar, 1000);
}

function Start() {
	postPlacar({ action: 'start' });
}

function Pause() {
	postPlacar({ action: 'pause' });
}

function change_screen(cat) {
	var ring = getSelectedRing();
	if (!ring || ring === '0') {
		alert('Selecione um ringue primeiro.');
		return;
	}
	$.post('botao.php', { ring: ring, cat: cat }, function (data) {
		$('#functions').html(data);
	}).fail(function (jqXHR) {
		alert(jqXHR.status + ' ' + jqXHR.statusText + ' $.post failed!');
	});
}

function Form() {
	postPlacar({
		action: 'save_form',
		j_a: $('#a').val() || 0,
		j_b: $('#b').val() || 0,
		j_c: $('#c').val() || 0
	}, function () {
		$('#a').val('0');
		$('#b').val('0');
		$('#c').val('0');
	});
}

function Arm() {
	postPlacar({
		action: 'save_arm',
		j_a: $('#a').val() || 0,
		j_b: $('#b').val() || 0,
		j_c: $('#c').val() || 0
	}, function () {
		$('#a').val('0');
		$('#b').val('0');
		$('#c').val('0');
	});
}

function ajustarPonto(id_input, delta, action) {
	var input = $(id_input);
	var atual = parseInt(input.val(), 10);
	if (isNaN(atual)) {
		atual = 0;
	}
	var novoValor = Math.max(0, atual + delta);
	input.val(novoValor);

	postPlacar({
		action: action,
		p_v: $('#p_v').val() || 0,
		a_v: $('#a_v').val() || 0,
		p_b: $('#p_b').val() || 0,
		a_b: $('#a_b').val() || 0
	});
}

function Mais_spa(id_input) {
	ajustarPonto(id_input, 1, 'save_spa');
}

function Menos_spa(id_input) {
	ajustarPonto(id_input, -1, 'save_spa');
}

function Troca_spa() {
	postPlacar({ action: 'troca_spa' }, function () {
		$('#p_b').val(0);
		$('#a_b').val(0);
		$('#p_v').val(0);
		$('#a_v').val(0);
		change_screen(3);
	});
}

function Mais_com(id_input) {
	ajustarPonto(id_input, 1, 'save_com');
}

function Menos_com(id_input) {
	ajustarPonto(id_input, -1, 'save_com');
}

function Troca_com() {
	postPlacar({ action: 'troca_com' }, function () {
		$('#p_b').val(0);
		$('#a_b').val(0);
		$('#p_v').val(0);
		$('#a_v').val(0);
		change_screen(4);
	});
}

function Nota(id_input, value) {
	$(id_input).val(value);
}
/* EvoloTech admin: FAQ repeater, media picker, character counters. */
(function ($) {
	'use strict';
	function reindex($wrap) {
		var key = $wrap.data('key');
		$wrap.find('.evt-faqs__row').each(function (i) {
			$(this).find('input,textarea').each(function () {
				this.name = this.name.replace(/\[[^\]]*\](\[[qa]\])$/, '[' + i + ']$1');
				if (this.name.indexOf(key) !== 0) { this.name = key + this.name; }
			});
		});
	}
	$(document).on('click', '.evt-faqs__add', function () {
		var $box = $(this).closest('.evt-meta__field');
		var $wrap = $box.find('[data-evt-faqs]');
		var tpl = $box.find('.evt-faqs__tpl').html();
		$wrap.append(tpl.replace(/__i__/g, $wrap.children().length));
		reindex($wrap);
	});
	$(document).on('click', '.evt-faqs__remove', function () {
		var $wrap = $(this).closest('[data-evt-faqs]');
		$(this).closest('.evt-faqs__row').remove();
		reindex($wrap);
	});
	$(document).on('click', '.evt-media__pick', function (e) {
		e.preventDefault();
		var $m = $(this).closest('[data-evt-media]');
		var frame = wp.media({ title: 'Select image', multiple: false, library: { type: 'image' } });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			$m.find('input').val(a.id);
			$m.find('img').attr('src', (a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url)).css({ display: 'block', maxWidth: '100%', height: 'auto' });
		});
		frame.open();
	});
	$(document).on('click', '.evt-media__clear', function (e) {
		e.preventDefault();
		var $m = $(this).closest('[data-evt-media]');
		$m.find('input').val('');
		$m.find('img').attr('src', '').hide();
	});
	$('[data-evt-counter]').each(function () {
		var $f = $(this), max = parseInt($f.data('evt-counter'), 10);
		var $c = $('<span class="evt-counter"></span>').insertAfter($f);
		function upd() {
			var n = $f.val().length;
			$c.text(n + ' / ' + max).toggleClass('is-over', n > max);
		}
		$f.on('input', upd); upd();
	});
})(jQuery);

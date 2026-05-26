(function ($) {
	'use strict';

	var cfg = window.libmnsLmsPageLoader || {};
	var pages = cfg.pages || [];
	var readyClass = 'libmns-lms-pl-ready';
	var navClass = 'libmns-lms-pl-navigating';
	var screenClass = 'libmns-lms-pl-screen';

	function loaderEl() {
		return $('#libmns-lms-page-loader');
	}

	function setLoaderAria(show) {
		var $el = loaderEl();
		if (!$el.length) {
			return;
		}
		$el.attr('aria-hidden', show ? 'false' : 'true');
		$el.attr('aria-busy', show ? 'true' : 'false');
	}

	function hideLoader() {
		$('body').addClass(readyClass).removeClass(navClass);
		setLoaderAria(false);
	}

	function showLoader() {
		$('body').removeClass(readyClass).addClass(navClass);
		setLoaderAria(true);
	}

	function hrefTargetsLibraryAdmin(href) {
		if (!href || typeof href !== 'string') {
			return false;
		}
		var t = href.trim();
		if (!t || t === '#' || t.indexOf('javascript:') === 0 || t.indexOf('mailto:') === 0 || t.indexOf('tel:') === 0) {
			return false;
		}
		if (t.indexOf('admin.php') === -1 && t.indexOf('page=') === -1) {
			return false;
		}
		var m = /[?&]page=([^&]+)/.exec(t);
		if (!m) {
			return false;
		}
		var slug = decodeURIComponent(m[1].replace(/\+/g, ' '));
		return pages.indexOf(slug) !== -1;
	}

	$(function () {
		if (!$('body').hasClass('libmns-lms-pl-capable')) {
			return;
		}
		if ($('body').hasClass(screenClass)) {
			hideLoader();
		} else {
			setLoaderAria(false);
		}
	});

	$(window).on('load', function () {
		if ($('body').hasClass('libmns-lms-pl-capable') && $('body').hasClass(screenClass)) {
			hideLoader();
		}
	});

	$(window).on('pageshow', function (e) {
		if (e.originalEvent && e.originalEvent.persisted && $('body').hasClass(screenClass)) {
			hideLoader();
		}
	});

	$(document).on('click', 'a[href]', function (e) {
		if (!$('body').hasClass('libmns-lms-pl-capable')) {
			return;
		}
		var $a = $(this);
		if ($a.is('#wp-admin-bar-logout a, #user-logout a')) {
			return;
		}
		if ($a.attr('download') !== undefined) {
			return;
		}
		var target = $a.attr('target');
		if (target && target !== '' && target !== '_self') {
			return;
		}
		if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
			return;
		}
		var href = $a.attr('href');
		if (!hrefTargetsLibraryAdmin(href)) {
			return;
		}
		showLoader();
	});

	$(document).on('submit', 'form', function (e) {
		if (!$('body').hasClass('libmns-lms-pl-capable') || !$('body').hasClass(screenClass)) {
			return;
		}
		var form = this;
		var action = (form.getAttribute('action') || '').trim();
		if (!action || action === '#' || action.indexOf('javascript:') === 0) {
			action = window.location.href;
		}
		if (!hrefTargetsLibraryAdmin(action)) {
			return;
		}
		setTimeout(function () {
			if (e.isDefaultPrevented()) {
				return;
			}
			showLoader();
		}, 0);
	});
})(jQuery);

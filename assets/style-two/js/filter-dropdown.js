( function () {
	'use strict';

	function closeAllDropdowns( except ) {
		var openDrops = document.querySelectorAll( '.hme-filter-dropdown.is-open' );
		for ( var i = 0; i < openDrops.length; i++ ) {
			if ( except && openDrops[ i ] === except ) {
				continue;
			}
			openDrops[ i ].classList.remove( 'is-open' );
			var trig = openDrops[ i ].querySelector( '.hme-filter-dropdown__trigger' );
			if ( trig ) {
				trig.setAttribute( 'aria-expanded', 'false' );
			}
		}
		if ( ! except ) {
			document.body.classList.remove( 'hme-filter-sheet-open' );
		}
	}

	function getSelectTitle( select ) {
		if ( select.id ) {
			var label = document.querySelector( 'label[for="' + select.id + '"]' );
			if ( label && label.textContent ) {
				return label.textContent.trim();
			}
		}
		var firstOpt = select.options && select.options[ 0 ];
		return firstOpt ? firstOpt.textContent.trim() : 'Select';
	}

	function enhanceSelect( select ) {
		if ( ! select || select.dataset.hmeDropdownInit === '1' ) {
			return;
		}
		select.dataset.hmeDropdownInit = '1';
		select.classList.add( 'hme-native-select-hidden' );
		select.setAttribute( 'tabindex', '-1' );
		select.setAttribute( 'aria-hidden', 'true' );

		var wrapper = document.createElement( 'div' );
		wrapper.className = 'hme-filter-dropdown';

		var trigger = document.createElement( 'button' );
		trigger.type = 'button';
		trigger.className = 'hme-filter-dropdown__trigger';
		trigger.setAttribute( 'aria-haspopup', 'listbox' );
		trigger.setAttribute( 'aria-expanded', 'false' );

		var triggerText = document.createElement( 'span' );
		triggerText.className = 'hme-filter-dropdown__value';

		var triggerIcon = document.createElement( 'span' );
		triggerIcon.className = 'hme-filter-dropdown__chevron fa-solid fa-chevron-down';
		triggerIcon.setAttribute( 'aria-hidden', 'true' );

		trigger.appendChild( triggerText );
		trigger.appendChild( triggerIcon );

		var backdrop = document.createElement( 'div' );
		backdrop.className = 'hme-filter-dropdown__backdrop';
		backdrop.setAttribute( 'aria-hidden', 'true' );

		var panel = document.createElement( 'div' );
		panel.className = 'hme-filter-dropdown__panel';
		panel.setAttribute( 'role', 'listbox' );

		var sheetHead = document.createElement( 'div' );
		sheetHead.className = 'hme-filter-dropdown__sheet-head';

		var sheetTitle = document.createElement( 'span' );
		sheetTitle.className = 'hme-filter-dropdown__sheet-title';
		sheetTitle.textContent = getSelectTitle( select );

		var sheetClose = document.createElement( 'button' );
		sheetClose.type = 'button';
		sheetClose.className = 'hme-filter-dropdown__sheet-close';
		sheetClose.setAttribute( 'aria-label', 'Close' );
		sheetClose.innerHTML = '&times;';

		sheetHead.appendChild( sheetTitle );
		sheetHead.appendChild( sheetClose );
		panel.appendChild( sheetHead );

		var list = document.createElement( 'div' );
		list.className = 'hme-filter-dropdown__list';
		panel.appendChild( list );

		function syncFromSelect() {
			var selectedOpt = select.options[ select.selectedIndex ] || select.options[ 0 ];
			triggerText.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

			var items = list.querySelectorAll( '.hme-filter-dropdown__option' );
			for ( var i = 0; i < items.length; i++ ) {
				var isSelected = items[ i ].dataset.value === select.value;
				items[ i ].classList.toggle( 'is-selected', isSelected );
				items[ i ].setAttribute( 'aria-selected', isSelected ? 'true' : 'false' );
			}
		}

		function buildOptions() {
			list.innerHTML = '';
			for ( var i = 0; i < select.options.length; i++ ) {
				var opt = select.options[ i ];
				var btn = document.createElement( 'button' );
				btn.type = 'button';
				btn.className = 'hme-filter-dropdown__option';
				btn.setAttribute( 'role', 'option' );
				btn.dataset.value = opt.value;
				btn.textContent = opt.textContent.trim();

				btn.addEventListener( 'click', function ( e ) {
					e.stopPropagation();
					var newVal = this.dataset.value;
					if ( select.value !== newVal ) {
						select.value = newVal;
						select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
						if ( window.jQuery ) {
							window.jQuery( select ).trigger( 'change' );
						}
					}
					syncFromSelect();
					closeAllDropdowns();
				} );

				list.appendChild( btn );
			}
			syncFromSelect();
		}

		buildOptions();

		trigger.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			e.stopPropagation();
			var willOpen = ! wrapper.classList.contains( 'is-open' );
			closeAllDropdowns( willOpen ? wrapper : null );
			wrapper.classList.toggle( 'is-open', willOpen );
			trigger.setAttribute( 'aria-expanded', willOpen ? 'true' : 'false' );
			document.body.classList.toggle( 'hme-filter-sheet-open', willOpen && window.innerWidth <= 767 );

			if ( willOpen ) {
				var active = list.querySelector( '.hme-filter-dropdown__option.is-selected' );
				if ( active && active.scrollIntoView ) {
					active.scrollIntoView( { block: 'nearest' } );
				}
			}
		} );

		backdrop.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
			closeAllDropdowns();
		} );

		sheetClose.addEventListener( 'click', function ( e ) {
			e.stopPropagation();
			closeAllDropdowns();
		} );

		select.addEventListener( 'change', syncFromSelect );

		var form = select.closest( 'form' );
		if ( form ) {
			form.addEventListener( 'reset', function () {
				window.setTimeout( syncFromSelect, 0 );
			} );
		}

		wrapper.appendChild( trigger );
		wrapper.appendChild( backdrop );
		wrapper.appendChild( panel );
		select.parentNode.insertBefore( wrapper, select.nextSibling );
	}

	function initFilterDropdowns() {
		if ( ! document.body || ! document.body.classList.contains( 'hmestyle-style-two' ) ) {
			return;
		}
		var selects = document.querySelectorAll( '.movie-engine-filter-bar select.movie-engine-filter-select, .movie-engine-filter-bar select.me-filter-select' );
		for ( var i = 0; i < selects.length; i++ ) {
			enhanceSelect( selects[ i ] );
		}
	}

	document.addEventListener( 'click', function ( e ) {
		if ( ! e.target.closest( '.hme-filter-dropdown' ) ) {
			closeAllDropdowns();
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			closeAllDropdowns();
		}
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initFilterDropdowns );
	} else {
		initFilterDropdowns();
	}
}() );

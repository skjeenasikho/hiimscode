function initDatatable(parameters){

	let { selector, url, serverSide, orderColumn, processing, 
			stateSave, ordering, searching, bLengthChange, animation, buttonStyle, urlString, getDatatableRows  } = parameters;
    if( $(selector).length ){

		hoverAnimation(( typeof animation !== 'undefined')?animation: true);

		urlString = (typeof urlString !== 'undefined')? urlString: '';
		

		let tableApi = $(selector).DataTable({
			"serverSide": (typeof serverSide !== 'undefined' )? serverSide : true,
			processing: (typeof processing !== 'undefined' )? processing : true,
			stateSave: (typeof stateSave !== 'undefined' )? stateSave :  true,
			"ordering": (typeof ordering !== 'undefined' )? ordering : true,
			"searching" : (typeof searching !== 'undefined' )? searching : true,
			"bLengthChange" : (typeof bLengthChange !== 'undefined' )? bLengthChange : true,
			order: [ orderColumn ],
			"ajax": {
				"url"  : `${baseUrl}/${url}`,
				"type" : "GET",
				"data" : urlString
			},
			"initComplete": function() {
				if( buttonStyle == 'borderNone' ){
					paginationBorderNone(true, selector);
				}else if(buttonStyle == 'circle'){
					paginationCircle(true, selector);
				}
				$(selector).closest('.card').find('.skeleton').remove();
				$(selector).show();

				if( typeof getDatatableRows === 'function'){
					let data = tableApi.rows().data().toArray();
					getDatatableRows(data);
				}

            },
			"language": {
                "paginate": {
                    "previous": '<i class="fa fa-chevron-left" aria-hidden="true"></i>',
                    "next": '<i class="fa fa-chevron-right" aria-hidden="true"></i>'
                }
            },
			"drawCallback": function(settings) {
				if( buttonStyle == 'borderNone' ){
					paginationBorderNone(true, selector);
				}else if(buttonStyle == 'circle'){
					paginationCircle(true, selector);
				}
            }

		});
		
		if (typeof searching !== 'undefined' && !searching) {
			$(selector).closest('.dataTables_wrapper').find('.dataTables_filter').css({'display': 'none'});
		}

		return tableApi;
	}
}

const hoverAnimation = (animation) => {
	if (typeof animation !== 'undefined' && animation) {
		let css = `
			.table-server_side tbody tr {
				transition: box-shadow 0.3s ease-in-out;
				cursor: pointer;
			}
			
		`;
		let style = document.createElement('style');
		style.type = 'text/css';
		style.appendChild(document.createTextNode(css));
		document.head.appendChild(style);
	}
}

const paginationBorderNone = (squareButton, selector) => {
	if (typeof squareButton !== 'undefined' && squareButton) {
		$(selector).closest('.dataTables_wrapper').find('.dataTables_paginate .page-link').css({ 'border': 'none', 'margin-left': '4px' });	
	}
}

const paginationCircle = (circleButton, selector) => {
	if (typeof circleButton !== 'undefined' && circleButton) {
		$(selector).closest('.dataTables_wrapper').find('.dataTables_paginate .page-link').css({ 'border-radius': '100%', 'margin-left': '4px' });	
	}
}



const baseUrl = $('meta[name=base_url]').attr('content');
const csrfToken = $('meta[name=csrf_test_name]').attr('content');
const csrfName = 'csrf_test_name';

const initCompleteFun = (tableId, parameters) => {
	return function () {
		$(tableId).closest('.container-fluid').find('.skeleton').remove();
		$(tableId).show();
		if(typeof parameters !== 'undefined' && typeof parameters.serachFields !== 'undefined'){

			this.api()
				.columns(parameters.serachFields)
				.every(function () {
					let column = this;
					let indexNumber = String(column.index());
					if( typeof parameters.serachInputFields !== 'undefined' && Object.keys(parameters.serachInputFields).includes(String(indexNumber)) ){
						let div = document.createElement('div');
						div.className = "form-group has-search position-relative SerachDatatableFilter";
						div.style.width = "100%";

						let input = document.createElement('input');
						input.placeholder = 'Search...';
						input.className = 'form-control';

						let span = document.createElement('span');
						span.className = 'fa fa-times form-control-feedback clearField';
						span.setAttribute('columnindex', indexNumber);
						span.setAttribute('isdraw', 'no')
						span.style.display = 'block';
						span.style.position = 'absolute';
						span.style.top = '7px';
						span.style.right = '2px';
						div.appendChild(input);
						
						column.header().append(div);
						input.addEventListener('keyup', () => {
							let lengthValue = 0;
							console.log(parameters.serachInputFields);
							if(typeof parameters.serachInputFields !== 'undefined'){
								if( typeof parameters.serachInputFields[indexNumber]  ){
									lengthValue = parameters.serachInputFields[indexNumber];
								}
								if( input.value.length > 0  ){
									div.appendChild(span);
									span.style.display = 'block';
									span.setAttribute('checklength', lengthValue)
									span.setAttribute('inputlength', lengthValue)
								}
								if( input.value !== '' && input.value.length > lengthValue && column.search() !== input.value ){
									span.setAttribute('isdraw', 'yes')
									column.search(input.value).draw()
								}
							}

						});
					}

					let dropDownSelect = Object.keys(parameters.serachSelectFields);
					if( $('#loginBranchId').val() == 0 ){ 
						dropDownSelect.push(1);
					}

					if( typeof parameters.serachSelectFields !== 'undefined' && dropDownSelect.includes(indexNumber) ){
						let div = document.createElement('div');
						div.style.width = "100%";
						let select = document.createElement('select');

						var allOptionVal = null;
						if( typeof parameters.serachSelectFields[indexNumber] !==  'undefined' ){
							allOptionVal = $(parameters.serachSelectFields[indexNumber]).val();
						}
						
						if( allOptionVal && allOptionVal !== '' && allOptionVal !== 'undefined' ){
							allOptionVal = JSON.parse(allOptionVal)
							let option = document.createElement("option");
							option.text = "All";
							option.value = "";
							select.appendChild(option);
							for (let data of allOptionVal) {
								let option = document.createElement("option");
								option.text = data.name;
								option.value = data.id;
								select.appendChild(option);
							}
							setTimeout(function(){
								$(select).select2();
							}, 50);
							div.append(select);
							column.header().append(div);
							$(select).on('select2:select', function (e) {
								var data = e.params.data.id;
								column.search(data).draw();
							});
						}
					}
				});
		}
	}
}

const initOnClickEvent = (dataTable, tableId, parameters) => {	
	$(document).on('click', '.clearField', function(){
		let columnindex = $(this).attr('columnindex');
		let isdraw = $(this).attr('isdraw');
		$(this).siblings('input').val('');
		if( isdraw == 'yes' ){
			dataTable.columns(columnindex).search('').draw();
		}
		$(this).hide();
	})

	if(typeof parameters.branchId !== 'undefined'){
		if( $('#loginBranchId').val() != 0 ){
			dataTable.on('draw.dt', function () {
				dataTable.column(parameters.branchId).visible(false);
			});
		}else{
			dataTable.on('draw.dt', function () {
				dataTable.column(parameters.branchId).visible(true);
			});
		}
		$('.select2Branch').on('select2:select', function (e) {
			var data = e.params.data.id;
			dataTable.columns(parameters.branchId).search(data).draw();
		});
	}

	$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
		$(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
		dataTable.columns(7).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
	});

	$(document).on('click', '#resetDatatable', function(){
		localStorage.clear();
		$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
		$('.select2Branch').val('').trigger('change');
		$('.select2Doctor').val('').trigger('change');

		$('select').each(function () {
			if ($(this).hasClass('select2-hidden-accessible')) {
				$(this).val(null).trigger('change');
			}
		});

		$('.SerachDatatableFilter').children('input').val('');
		$('.SerachDatatableFilter .clearField').hide();
		dataTable.columns([1, 2, 3, 4, 5, 6, 7, 8, 9, 10]).search('').draw();
	})
	
	$(window).on('load', function() {
		localStorage.clear();
		$(`${tableId}_processing`).hide();
		let checkValueExist = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
		let drawColumn = [];
		for( let value of checkValueExist ){
			if( dataTable.columns(value).search()[0] != '' ){
				drawColumn.push(value)
			}
		}
		if( drawColumn.length > 0 ){
			dataTable.columns(drawColumn).search('').draw();
		}
	});
}


function initDateRange(limitDays = 2, data = {}){
	var start = moment().subtract(limitDays, 'days');
	var end = moment();
	
	$('input[name="dates"]').daterangepicker({
		autoUpdateInput: false,
		...data,
		locale: {
			format: 'MMMM D, YYYY'
		},
		startDate: start,
        endDate: end,
        ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
	}, cb);
	
	cb(start, end);
	
	
    function cb(start, end) {
		$('input[name="dates"]').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }
	
	$(document).ready(function(){
		$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
		$('.select2Branch').val('').trigger('change');
		$('.select2Doctor').val('').trigger('change');
	});
}

if( $('#opdDatatable').length || $('#dischargeDatatable').length || $('#pendingDischargeDatatable').length || $('#walletListDatatable').length || $('#giftHistory').length || $('#discountApprovalListPackage').length || $('#voucherHistoryDT').length || $('#bedExtendList').length ){

	var limitDays = 2;
	initDateRange(limitDays);
	var select2Branch = $('.select2Branch').select2();
	var select2Doctor = $('.select2Doctor').select2();

	
	if( $('#opdDatatable').length ){
		let opdDatatable = $('#opdDatatable').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}admin/appointment/opdListByDatatable`,
				"type" : "GET"
			},
			"initComplete": function () {
				$('#opdDatatable').closest('.container-fluid').find('.skeleton').remove();
				$('#opdDatatable').show();

				this.api()
					.columns([2, 5, 6, 1])
					.every(function () {
						let column = this;
						let indexNumber = column.index();

						let onlySearchFiled = [2];

						if( onlySearchFiled.includes(indexNumber) ){
							let div = document.createElement('div');
							div.className = "form-group has-search position-relative SerachDatatableFilter";
							div.style.width = "135px";
	
							let input = document.createElement('input');
							input.placeholder = 'Search...';
							input.className = 'form-control';
	
							let span = document.createElement('span');
							span.className = 'fa fa-times form-control-feedback clearField';
							span.setAttribute('columnindex', indexNumber);
							span.setAttribute('isdraw', 'no')
							div.appendChild(input);
							
							column.header().append(div);
							input.addEventListener('keyup', () => {
								let lengthValue = 0;
								if( indexNumber == 2 ){
									lengthValue = 7;
								}else if( indexNumber == 5 ){
									lengthValue = 5;
								}	
								if( input.value.length > 0  ){
									div.appendChild(span);
									span.style.display = 'block';
									span.setAttribute('checklength', lengthValue)
									span.setAttribute('inputlength', lengthValue)
								}
								if( input.value !== '' && input.value.length > lengthValue && column.search() !== input.value ){
									span.setAttribute('isdraw', 'yes')
									column.search(input.value).draw()
								}
							});
						}

						let dropDownSelect = [6];
						if( $('#loginBranchId').val() == 0 ){ 
							dropDownSelect.push(1);
						}

						if( dropDownSelect.includes(indexNumber) ){

							let div = document.createElement('div');
							div.style.width = "170px";
							let select = document.createElement('select');
							
							var selectClass = 'select2Doctor';
							var allOptionVal = $('#allDoctor').val();
							if( indexNumber == 6 ){
								selectClass = 'select2Doctor';
								allOptionVal = $('#allDoctor').val();
							}else if( indexNumber == 1 ){
								selectClass = 'select2Branch';
								allOptionVal = $('#allBranch').val();
							}
							select.className = selectClass;
							
							if( allOptionVal !== '' ){
								allOptionVal = JSON.parse(allOptionVal)
								
								let option = document.createElement("option");
								option.text = "--Select--";
								option.value = "";
								select.appendChild(option);
								for (let data of allOptionVal) {
									let option = document.createElement("option");
									option.text = data.name;
									option.value = data.id;
									select.appendChild(option);
								}
								setTimeout(function(){
									$(`.${selectClass}`).select2()
								}, 50);
							}
							
							div.append(select);
							column.header().append(div);

							$(`.${selectClass}`).on('select2:select', function (e) {
								var data = e.params.data.id;
								column.search(data).draw();
							});
							
						}
					});
			}
		});


		$(document).on('click', '.clearField', function(){
			let columnindex = $(this).attr('columnindex');
			let isdraw = $(this).attr('isdraw');
			$(this).siblings('input').val('');
			if( isdraw == 'yes' ){
				opdDatatable.columns(columnindex).search('').draw();
			}
			$(this).hide();
		})
	
		if( $('#loginBranchId').val() != 0 ){
			opdDatatable.on('draw.dt', function () {
				opdDatatable.column(1).visible(false);
			});
		}else{
			opdDatatable.on('draw.dt', function () {
				opdDatatable.column(1).visible(true);
			});
		}
	
	
		$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
		  $(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
		  opdDatatable.columns(7).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
		});

		$('.select2Branch').on('select2:select', function (e) {
			var data = e.params.data.id;
			opdDatatable.columns(1).search(data).draw();
		});

		$(document).on('click', '#resetOpdDatatable', function(){
			localStorage.clear();
			$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
			$('.select2Branch').val('').trigger('change');
			$('.select2Doctor').val('').trigger('change');
			$('.SerachDatatableFilter').children('input').val('');
			$('.SerachDatatableFilter .clearField').hide();
			opdDatatable.columns([1, 2, 6, 5, 7]).search('').draw();
		})
		
		$(window).on('load', function() {
		   localStorage.clear();
		   $('#opdDatatable_processing').hide();
		   let checkValueExist = [1, 2, 6, 5, 7];
		   let drawColumn = [];
		   for( let value of checkValueExist ){
		       if( opdDatatable.columns(value).search()[0] != '' ){
		            drawColumn.push(value)
		       }
		   }
		   if( drawColumn.length > 0 ){
		       opdDatatable.columns(drawColumn).search('').draw();
		   }
		});

		

	}

	if( $('#dischargeDatatable').length ){
		let columnsIndexes = [1, 3, 5] 
		let dischargeDatatable = $('#dischargeDatatable').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}admin/patient/dischargeListDatatable`,
				"type" : "GET"
			},
			"initComplete": function () {

				$('#dischargeDatatable').closest('.container-fluid').find('.skeleton').remove();
				$('#dischargeDatatable').show();

				this.api()
					.columns(columnsIndexes)
					.every(function () {
						let column = this;
						let indexNumber = column.index();

						let onlySearchFiled = [1, 3, 5];

						if( onlySearchFiled.includes(indexNumber) ){
							let div = document.createElement('div');
							div.className = "form-group has-search position-relative SerachDatatableFilter";
							div.style.width = "135px";
	
							let input = document.createElement('input');
							input.placeholder = 'Search...';
							input.className = 'form-control';
	
							let span = document.createElement('span');
							span.className = 'fa fa-times form-control-feedback clearField';
							span.setAttribute('columnindex', indexNumber);
							span.setAttribute('isdraw', 'no')
							div.appendChild(input);
							
							column.header().append(div);
							input.addEventListener('keyup', () => {
								let lengthValue = 0;
								if( indexNumber == 2 ){
									lengthValue = 7;
								}else if( indexNumber == 5 ){
									lengthValue = 5;
								}	
								if( input.value.length > 0  ){
									div.appendChild(span);
									span.style.display = 'block';
									span.setAttribute('checklength', lengthValue)
									span.setAttribute('inputlength', lengthValue)
								}
								if( input.value !== '' && input.value.length > lengthValue && column.search() !== input.value ){
									span.setAttribute('isdraw', 'yes')
									column.search(input.value).draw()
								}
							});
						}	
					});

			}
		});


		$(document).on('click', '.clearField', function(){
			let columnindex = $(this).attr('columnindex');
			let isdraw = $(this).attr('isdraw');
			$(this).siblings('input').val('');
			if( isdraw == 'yes' ){
				dischargeDatatable.columns(columnindex).search('').draw();
			}
			$(this).hide();
		})
	
	
		$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
		  $(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
		  dischargeDatatable.columns(8).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
		});

		$(document).on('click', '#resetOpdDatatable', function(){
			localStorage.clear();
			$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
			$('.select2Branch').val('').trigger('change');
			$('.select2Doctor').val('').trigger('change');
			$('.SerachDatatableFilter').children('input').val('');
			$('.SerachDatatableFilter .clearField').hide();
			dischargeDatatable.columns(columnsIndexes).search('').draw();
		})
		
		$(window).on('load', function() {
		   localStorage.clear();
		   $('#dischargeDatatable_processing').hide();
		   let checkValueExist = columnsIndexes;
		   let drawColumn = [];
		   for( let value of checkValueExist ){
		       if( dischargeDatatable.columns(value).search()[0] != '' ){
		            drawColumn.push(value)    
		       }
		   }
		   if( drawColumn.length > 0 ){
			dischargeDatatable.columns(drawColumn).search('').columns().search('').draw();
		   }
		});

	}
	if( $('#pendingDischargeDatatable').length ){
		let columnsIndexes = [1, 2, 3] 
		let pendingDischargeDatatable = $('#pendingDischargeDatatable').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}admin/patient/pendingDischargeListDatatable`,
				"type" : "GET"
			},
			"initComplete": function () {

				$('#pendingDischargeDatatable').closest('.container-fluid').find('.skeleton').remove();
				$('#pendingDischargeDatatable').show();

				this.api()
					.columns(columnsIndexes)
					.every(function () {
						let column = this;
						let indexNumber = column.index();

						let onlySearchFiled = [1, 2, 3];

						if( onlySearchFiled.includes(indexNumber) ){
							let div = document.createElement('div');
							div.className = "form-group has-search position-relative SerachDatatableFilter";
							div.style.width = "135px";
	
							let input = document.createElement('input');
							input.placeholder = 'Search...';
							input.className = 'form-control';
	
							let span = document.createElement('span');
							span.className = 'fa fa-times form-control-feedback clearField';
							span.setAttribute('columnindex', indexNumber);
							span.setAttribute('isdraw', 'no')
							div.appendChild(input);
							
							column.header().append(div);
							input.addEventListener('keyup', () => {
								let lengthValue = 0;
								if( indexNumber == 2 ){
									lengthValue = 7;
								}else if( indexNumber == 5 ){
									lengthValue = 5;
								}	
								if( input.value.length > 0  ){
									div.appendChild(span);
									span.style.display = 'block';
									span.setAttribute('checklength', lengthValue)
									span.setAttribute('inputlength', lengthValue)
								}
								if( input.value !== '' && input.value.length > lengthValue && column.search() !== input.value ){
									span.setAttribute('isdraw', 'yes')
									column.search(input.value).draw()
								}
							});
						}	
						let dropDownSelect = [1];
						if( $('#loginBranchId').val() == 0 ){ 
							dropDownSelect.push(1);
						}

						if( dropDownSelect.includes(indexNumber) ){

							let div = document.createElement('div');
							div.style.width = "170px";
							let select = document.createElement('select');
							
							if( indexNumber == 1 ){
								selectClass = 'select2Branch';
								allOptionVal = $('#allBranch').val();
							}
							select.className = selectClass;
							
							if( allOptionVal !== '' ){
								allOptionVal = JSON.parse(allOptionVal)
								
								let option = document.createElement("option");
								option.text = "--Select--";
								option.value = "";
								select.appendChild(option);
								for (let data of allOptionVal) {
									let option = document.createElement("option");
									option.text = data.name;
									option.value = data.id;
									select.appendChild(option);
								}
								setTimeout(function(){
									$(`.${selectClass}`).select2()
								}, 50);
							}
							
							div.append(select);
							column.header().append(div);
							$(div).prev('.SerachDatatableFilter').find('input').hide();

							$(`.${selectClass}`).on('select2:select', function (e) {
								var data = e.params.data.id;
								column.search(data).draw();
							});
							  
						}
					});

			}
		});


		$(document).on('click', '.clearField', function(){
			let columnindex = $(this).attr('columnindex');
			let isdraw = $(this).attr('isdraw');
			$(this).siblings('input').val('');
			if( isdraw == 'yes' ){
				pendingDischargeDatatable.columns(columnindex).search('').draw();
			}
			$(this).hide();
		})
		if( $('#loginBranchId').val() != 0 ){
			pendingDischargeDatatable.on('draw.dt', function () {
				pendingDischargeDatatable.column(1).visible(false);
			});
		}else{
			pendingDischargeDatatable.on('draw.dt', function () {
				pendingDischargeDatatable.column(1).visible(true);
			});
		}
		
		$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
		  $(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
		  pendingDischargeDatatable.columns(6).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
		});

		$('.select2Branch').on('select2:select', function (e) {
			var data = e.params.data.id;
			pendingDischargeDatatable.columns(1).search(data).draw();
		});

		$(document).on('click', '#resetOpdDatatable', function(){
			localStorage.clear();
			$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
			$('.select2Branch').val('').trigger('change');
			$('.SerachDatatableFilter').children('input').val('');
			$('.SerachDatatableFilter .clearField').hide();
			pendingDischargeDatatable.columns(columnsIndexes).search('').draw();
		})
		
		$(window).on('load', function() {
		   localStorage.clear();
		   $('#pendingDischargeDatatable_processing').hide();
		   let checkValueExist = columnsIndexes;
		   let drawColumn = [];
		   for( let value of checkValueExist ){
		       if( pendingDischargeDatatable.columns(value).search()[0] != '' ){
		            drawColumn.push(value)    
		       }
		   }
		   if( drawColumn.length > 0 ){
			pendingDischargeDatatable.columns(drawColumn).search('').columns().search('').draw();
		   }
		});

	}
	if( $('#walletListDatatable').length ){
		let walletListDatatable = $('#walletListDatatable').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}wallet/walletListingDatatable`,
				"type" : "GET"
			},
			"initComplete": initCompleteFun("#walletListDatatable", {
				serachFields: [1, 2, 3, 4],
				serachInputFields: { 2: 5, 3: 6 },
				serachSelectFields: { 1: '#allBranch', 4: "#allDoctor"}
			})
		});
		initOnClickEvent(walletListDatatable, '#walletListDatatable', {branchId: 1});
	
	}

	if( $('#voucherHistoryDT').length ){
		let voucherHistoryDT = $('#voucherHistoryDT').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}voucher/dtHistory`,
				"type" : "GET"
			},
			"initComplete": initCompleteFun("#voucherHistoryDT", {
				serachFields: [1, 2, 3],
				serachInputFields: { 2: 6, 3 : 5 },
				serachSelectFields: { 1: '#allBranch'}
			})
		});
		initOnClickEvent(voucherHistoryDT, '#voucherHistoryDT', {branchId: 1});
	}

	if( $('#discountApprovalListPackage').length ){
		let discountApprovalListPackage = $('#discountApprovalListPackage').DataTable({
			"serverSide": true,
			processing: true,
			stateSave: true ,
			"ordering": false,
			
			order: [
				[1, 'desc'],
			],
			"ajax": {
				"url"  : `${baseUrl}admin/Discount_approval/discountApprovalList`,
				"type" : "GET"
			},
			"initComplete": initCompleteFun("#discountApprovalListPackage", {
				serachFields: [1, 2],
				serachInputFields: { 2: 5 },
				serachSelectFields: { 1: '#allBranch'}
			})
		});
		initOnClickEvent(discountApprovalListPackage, '#discountApprovalListPackage', {branchId: 1});
	}
	
	if($('#bedExtendList').length){
		let bedExtendList = $('#bedExtendList').DataTable({
			serverSide: true,
			processing: true,
			stateSave: true ,
			ordering: false,
			order: [
				[1, 'desc'],
			],
			ajax: {
				url  : `${baseUrl}admin/beds/bedExtendDatatable`,
				type : 'GET'
			},
			initComplete: initCompleteFun('#bedExtendList', {
				serachFields: [1, 2],
				serachInputFields: { 2: 5 },
				serachSelectFields: { 1: '#allBranch'}
			})
		});
		initOnClickEvent(bedExtendList, '#bedExtendList', { branchId: 1 });
	}

}



if( $('#diagnosticServiceOrder').length ){
	initDateRange(3)
	let diagnosticServiceOrder = $('#diagnosticServiceOrder').DataTable({
		"serverSide": true,
		processing: true,
		stateSave: true ,
		"ordering": false,
		
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}diagnosticServices/getOrdersList`,
			"type" : "GET"
		},
		"initComplete": initCompleteFun("#diagnosticServiceOrder", {
			serachFields: [1, 2, 3],
			serachInputFields: { 2: 4, 3: 5 },
			serachSelectFields: { 1: '#allBranch'}
		})
	});
	initOnClickEvent(diagnosticServiceOrder, '#diagnosticServiceOrder', {branchId: 1});
}

if( $('#netsuiteDatatable').length ){
	initDateRange(2);
	let diagnosticServiceOrder = $('#netsuiteDatatable').DataTable({
		"serverSide": true,
		processing: true,
		stateSave: true ,
		"ordering": false,
		columnDefs: [
			{ targets: 1, width: '100px' },
			{ targets: 3, width: '170px' },
			{ targets: 4, width: '80px' }
		],
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}admin/netsuite/historyLogs`,
			"type" : "GET"
		},
		"initComplete": initCompleteFun("#netsuiteDatatable", {
			serachFields: [1, 3, 5, 6],
			serachInputFields: {3: 5},
			serachSelectFields: { 1: '#allBranch', 5: '#slug', 6: '#status'  }
		})
	});
	initOnClickEvent(diagnosticServiceOrder, '#netsuiteDatatable', {branchId: 1});
}

if( $('#paymentListDatatable').length ){
	var mode = $('#mode').val();
	let stringUrl = '';
	mode = {
		Cash_Amount: 'CASH',
		Online_Amount: 'ONLINE',
		System_UPI_Amount: 'UPI'
	}[mode] ?? mode;

	// if(mode !== '' ){
	// 	stringUrl = `?mode=${mode}`
	// }

	initDateRange(0);
	let paymentListDatatable = $('#paymentListDatatable').DataTable({
		"serverSide": true,
		processing: true,
		stateSave: true ,
		"ordering": false,
		columnDefs: [
			{ targets: 1, width: '100px' },
			{ targets: 4, width: '170px' },
		],
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}homecontroller/paymentListDatatable`,
			"type" : "GET"
		},
		"initComplete": initCompleteFun("#paymentListDatatable", { 
			serachFields: [1, 4, 6], 
			serachInputFields: {4: 5}, 
			serachSelectFields: { 1: '#allBranch', 6: '#payType' } 
		})
	});
	initOnClickEvent(paymentListDatatable, '#paymentListDatatable', {branchId: 1});
}

if( $('#arogyaBranchRule').length ){
	let arogyaBranchRule = $('#arogyaBranchRule').DataTable({
		"serverSide": true,
		processing: true,
		stateSave: true ,
		"ordering": false,
		paging: false,	
		info: false,
		lengthChange: false,
		columnDefs: [
			{ targets: 0, width: '500px' }
		],
		
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}arogya/branchRuleList`,
			"type" : "GET"
		},
		"initComplete": initCompleteFun("#arogyaBranchRule", {
			serachFields: [0],
			//serachInputFields: { 2: 5 },
			serachSelectFields: { 0: '#allBranch'}
		})
	});
	initOnClickEvent(arogyaBranchRule, '#arogyaBranchRule', {branchId: 1});
}


if( $('#giftHistory').length ){
	let giftHistory = $('#giftHistory').DataTable({
		"serverSide": true,
		processing: true,
		stateSave: true ,
		"ordering": false,
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}voucher/gitHistoryList`,
			"type" : "GET"
		},
		initComplete: initCompleteFun('#giftHistory', {
				serachFields: [1, 2, 3, 4],
				serachInputFields: { 2: 3, 3 : 6, 4 : 8 },
				serachSelectFields: { 1: '#allBranch'}
		})
	});
	initOnClickEvent(giftHistory, '#giftHistory', { branchId: 1 });
}



if ($('#state-saving-datatable-ccm').length) {
    $('#state-saving-datatable-ccm').DataTable({
        dom: 'Bfrtip', // Buttons enable karne ke liye zaroori hai
        buttons: [
            {
                extend: "csv",
                text: "Download List",
                className: "ccm-database",
                exportOptions: {
                    columns: ':not(:last-child)' // Last column ko exclude karega
                }
            }
        ]
    });
}

if ($('#state-active-lead').length) {
	$('#state-active-lead').DataTable({
	    "serverSide": true,
	    processing: true,
        order: [
            [1, 'desc'],
        ],
	    columnDefs: [
            { targets: [0, 3, 5, 6, 7, 8, 9, 10],
        		orderable: false }, // Disable sorting for the first and third columns (columns 0 and 2)
        ],
	    "ajax": {
	        "url"  : `${baseUrl}admin/lead/activeLeadDatatable`,
	        "data" : { csrfName : csrfToken },
	        "type" : "GET" // or "GET" depending on your server configuration
	    },
	});
}

if ($('#state-confirm-lead').length) {
	$('#state-confirm-lead').DataTable({
	    "serverSide": true,
	    processing: true,
        order: [
            [1, 'desc'],
        ],
	    columnDefs: [
            { targets: [0, 3, 5, 6, 7, 8, 9, 10],
        		orderable: false }, // Disable sorting for the first and third columns (columns 0 and 2)
        ],
	    "ajax": {
	        "url"  : `${baseUrl}admin/lead/confirmLeadDatatable`,
	        "data" : { csrfName : csrfToken },
	        "type" : "GET" // or "GET" depending on your server configuration
	    },
	});
}

if ($('#branchCampainList').length) {
	$('#branchCampainList').DataTable({
	    "serverSide": true,
	    processing: true,
        pageLength: 10,
	    "ajax": {
	        "url"  : `${baseUrl}admin/branch/getCapainList`,
	        "type" : "GET" // or "GET" depending on your server configuration
	    },
	});
}

if ($('#branchSaleLocked').length) {
	$('#branchSaleLocked').DataTable({
	    "serverSide": true,
	    processing: true,
        pageLength: 10,
	    "ajax": {
	        "url"  : `${baseUrl}admin/branch/getSaleLockedBranch`,
	        "type" : "GET" // or "GET" depending on your server configuration
	    },
	});
}
if ($('#patientVisit').length) {
	const patientVisit = $('#patientVisit').DataTable({
	                        "ordering": false,
							"serverSide": true,
							processing: true,
							pageLength: 10,
							
							"ajax": {
								"url"  : `${baseUrl}doctor/patient/getPatientVisit`,
								"type" : "GET" // or "GET" depending on your server configuration
							},
						});

	

	$('<div class="pull-right form-group mr-3">' +
		'<select class="form-control" id="selectPatientList" >'+
				'<option value="all">All Patient</option>'+
				'<option value="self">Self Patient</option>'+
				'</select>' + 
		'</div>').appendTo("#patientVisit_filter.dataTables_filter");
	$(".dataTables_filter label").addClass("pull-right");

	$(document).on('change','#selectPatientList',function(){
		let selectValue = $('#selectPatientList option:selected').val();
		patientVisit.column(0).search(selectValue).draw();
	})
}



$(document).ready(function(){
	$('.datepickersMedicine').daterangepicker({
		singleDatePicker: true,
		showDropdowns: true,
		minYear: 1940,
		maxYear: parseInt(moment().format('YYYY'),10),
		maxDate: moment(),
		autoApply: true,
		"drops": "up",
		locale: {
			format: 'DD-MM-YYYY'
		} 
	});


	if( $('#machine-saving-datatable').length > 0){
		$('#machine-saving-datatable').DataTable();
	}
	
})

$(document).on('click', '.addMorePaymentMedicine', function() {
	$(this).closest('tbody').find(".addMorePaymentTr").show();	
});

$(document).on('click', '.deleteRow', function() {
	$(this).closest('tr').hide();
});

$(document).on('click', '.customPopup', function() {
    let { url, id } = $(this).data();
    let loaderHtml = `
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-body">
                    	<i class="fa fa-circle-o-notch fa-spin fa-2x"></i>
                    <div>Loading...</div>
                </div>
            </div>
        </div>`;
    $('#bootstrapPopup').html(loaderHtml).modal({
        backdrop: 'static',
        keyboard: false,
        show: true
    });
    $('#bootstrapPopup').one('shown.bs.modal', function() {
        $.get(`${baseUrl}/${url}`, {id}, function(html) {
            $('#bootstrapPopup').html(html);
			$('.popupSelect2').select2({
				dropdownParent: $('#bootstrapPopup')
			});
        });
    });
});


/** Razorpay Pos Machine History */

if($('#history-log-datatable').length > 0 ){

    $(document).ready(function() {
    	var limitDays = 30;
    	var start = moment().subtract(limitDays, 'days');
    	var end = moment();
    	
    	$('input[name="dates"]').daterangepicker({
    		autoUpdateInput: false,
    		locale: {
    			format: 'MMMM D, YYYY'
    		},
    		startDate: start,
            endDate: end,
            ranges: {
    			'Today': [moment(), moment()],
    			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
    			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
    			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
    			'This Month': [moment().startOf('month'), moment().endOf('month')],
    			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
    	}, cb);
    	
    	cb(start, end);
    	function cb(start, end) {
    		$('input[name="dates"]').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
    	$(document).ready(function(){
    		$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
    		$('.select2Branch').val('').trigger('change');
    		$('.select2Doctor').val('').trigger('change');
    	});
    	$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
    		$(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
    		historyLogsTable.columns(10).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
    	  });
    
    	let historyLogsTable =  $('#history-log-datatable').DataTable({
    		
    		"serverSide": true,
    			processing: true,
    			stateSave: true ,
    			"ordering": false,
    			order: [
    				[1, 'desc'],
    			],
    		 "ajax":{
    			"url": `${baseUrl}admin/Razarpayposmachine/datatable`,
    			"type" :"GET"
    		 },
    		 "initComplete": function () {
    				 
    				this.api()
    					.columns([3, 2, 4,1, 5])
    					.every(function () {
    						let column = this;
    						let indexNumber = column.index();
    
    						let onlySearchFiled = [3, 2, 4, 5];
    
    						if( onlySearchFiled.includes(indexNumber) ){
    							let div = document.createElement('div');
    							div.className = "form-group has-search position-relative SerachDatatableFilter";
    							div.style.width = "135px";
    	
    							let input = document.createElement('input');
    							input.placeholder = 'Search...';
    							input.className = 'form-control';
    	
    							let span = document.createElement('span');
    							span.className = 'fa fa-times form-control-feedback clearField';
    							span.setAttribute('columnindex', indexNumber);
    							span.setAttribute('isdraw', 'no')
    							div.appendChild(input);
    							
    							column.header().append(div);
    							input.addEventListener('keyup', () => {
    								let lengthValue = 0;
    								if( indexNumber == 3 ){
    									lengthValue = 7;
    								}else if( indexNumber == 4 ){
    									lengthValue = 2;
    								}else if( indexNumber == 5 ){
    									lengthValue = 10;
    								}	
    								if( input.value.length > 0  ){
    									div.appendChild(span);
    									span.style.display = 'block';
    									span.setAttribute('checklength', lengthValue)
    									span.setAttribute('inputlength', lengthValue)
    								}
    								if( input.value !== '' && input.value.length > lengthValue && column.search() !== input.value ){
    									span.setAttribute('isdraw', 'yes')
    									column.search(input.value).draw()
    								}
    							});
    						}
    
    						let dropDownSelect = [1];
    						if( $('#loginBranchId').val() == 0 ){ 
    							dropDownSelect.push(1);
    						}
    
    						if( dropDownSelect.includes(indexNumber) ){
    
    							let div = document.createElement('div');
    							div.style.width = "170px";
    							let select = document.createElement('select');
    							
    							var selectClass = 'select2Doctor';
    							 
    							  if( indexNumber == 1 ){
    								selectClass = 'select2Branch';
    								allOptionVal = $('#allBranchs').val();
    							}
    							select.className = selectClass;
    							
    							if( allOptionVal !== '' ){
    								allOptionVal = JSON.parse(allOptionVal)
    								
    								let option = document.createElement("option");
    								option.text = "..Select..";
    								option.value = "";
    								select.appendChild(option);
    								for (let data of allOptionVal) {
    									let option = document.createElement("option");
    									option.text = data.name;
    									option.value = data.id;
    									select.appendChild(option);
    								}
    								setTimeout(function(){
    									$(`.${selectClass}`).select2()
    								}, 50);
    							}
    							
    							div.append(select);
    							column.header().append(div);
    
    							$(`.${selectClass}`).on('select2:select', function (e) {
    								var data = e.params.data.id;
    								column.search(data).draw();
    							});
    							
    						}
    
    	
    					});
    		 }
    		 
    	});
    	$(document).on('click', '.clearField', function(){
    		let columnindex = $(this).attr('columnindex');
    		let isdraw = $(this).attr('isdraw');
    		$(this).siblings('input').val('');
    		if( isdraw == 'yes' ){
    			historyLogsTable.columns(columnindex).search('').draw();
    		}
    		$(this).hide();
    	})
    	$(document).on('click', '#resethistorylogstable', function(){
    		localStorage.clear();
    		$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
    		$('.select2Branch').val('').trigger('change');
    		$('.select2Doctor').val('').trigger('change');
    		$('.SerachDatatableFilter').children('input').val('');
    		$('.SerachDatatableFilter .clearField').hide();
    		historyLogsTable.columns([ 2, 3,4, 1, 5]).search('').draw();
    	})
    });
}

/* All Client side datatable */

if($('#therapyTable').length  || $('#dischargeFeedbackTable').length || $('#opdFeedbackTable').length){
	var limitDays = 0;
	if($('#dischargeFeedbackTable').length || $('#opdFeedbackTable').length ){
		limitDays = 3;
	}
	var start = moment().subtract(limitDays, 'days');
	var end = moment();
	var Url = new URL(window.location.href);
	var dateParam = Url.searchParams.get("date");

	if (dateParam) {
		var dates = dateParam.split("__");
		if (dates.length === 2) {
			start = moment(dates[0], "YYYY-MM-DD");
			end   = moment(dates[1], "YYYY-MM-DD");
		}
	}

	$('input[name="dates"]').daterangepicker({
		autoUpdateInput: false,
		locale: {
			format: 'MMMM D, YYYY'
		},
		startDate: start,
        endDate: end,
        ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
	}, cb);
	
	cb(start, end);
	
	
    function cb(start, end) {
		$('input[name="dates"]').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    }
	$('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
		let startDate = picker.startDate.format('YYYY-MM-DD');
		let endDate   = picker.endDate.format('YYYY-MM-DD');
		window.location.href = `${Url.origin}${Url.pathname}?date=${startDate}__${endDate}`
	});
	var dateExport = "";
	if(dateParam){
		dateExport = Url.search;
	}


	
	if($('#dischargeFeedbackTable').length){
		$('#dischargeFeedbackTable').DataTable({
			searching: true,  
			ordering: false,
			lengthChange: false  ,
			responsive: true,
			initComplete: function () {
				$("#dischargeFeedbackTable_filter").closest('.row').find('div:eq(0)').prepend(
					`<a style='font-size: 0.88em; margin-right:10px;' 
						href='${baseUrl}admin/feedback/dischargeFeedbackExport${dateExport}' 
						id='therapyExport' 
						class='btn btn-success'>
						Export
					</a>`
				);
			}   
		});
	}

	if($('#opdFeedbackTable').length){
		$('#opdFeedbackTable').DataTable({
			searching: true,  
			ordering: false,
			lengthChange: false  ,
			responsive: true,
			initComplete: function () {
				$("#opdFeedbackTable_filter").closest('.row').find('div:eq(0)').prepend(
					`<a style='font-size: 0.88em; margin-right:10px;' 
						href='${baseUrl}admin/feedback/opdFeedbackExport${dateExport}' 
						id='therapyExport' 
						class='btn btn-success'>
						Export
					</a>`
				);
			}   
		});
	}


	/*  datatable therapy tracker  */

	if($('#therapyTable').length){
		$('#therapyTable').DataTable({
			searching: true,  
			ordering: false,
			lengthChange: false  ,
			responsive: true,
			initComplete: function () {
				$("#therapyTable_filter").closest('.row').find('div:eq(0)').prepend(
					`<a style='font-size: 0.88em; margin-right:10px;' 
						href='${baseUrl}admin/patient/addTherapyTrakerExport${dateExport}' 
						id='therapyExport' 
						class='btn btn-success'>
						Export
					</a>`
				);
			}   
		});
	}

}

if( $('#therapyTrackerDatatable').length ){
	var urlParams = new URLSearchParams(window.location.search);
	const param = urlParams.get('status');
	const status = (!param || param === 'undefined') ? 'pending' : param;
	const therapyStartParam = urlParams.get('therapyStart');
	const therapyEndParam = urlParams.get('therapyEnd');
	let therapyDateSearch = '';
	let therapyStartDate;
	let therapyEndDate;
	if (therapyStartParam && therapyEndParam) {
		therapyStartDate = moment(therapyStartParam, 'MMMM D, YYYY', true);
		therapyEndDate = moment(therapyEndParam, 'MMMM D, YYYY', true);
		if (therapyStartDate.isValid() && therapyEndDate.isValid()) {
			therapyDateSearch = therapyStartDate.format('MMMM D, YYYY') + '__' + therapyEndDate.format('MMMM D, YYYY');
		}
	}

	let serverMsg = "No data available in table";
	let therapyTrackerDatatable = $('#therapyTrackerDatatable').DataTable({
		"serverSide": true,
		processing: true,
		"ordering": false,
		order: [
			[1, 'desc'],
		],
		"ajax": {
			"url"  : `${baseUrl}patientops/tracker/datatableList`,
			"type" : "GET",
			dataSrc: function (json) {
				serverMsg = json.message || "No data available in table";
				return json.data;
			},
			"data": function (data) {
				data.status = status;
				if (therapyDateSearch && data.columns && data.columns[7]) {
					data.columns[7].search.value = therapyDateSearch;
				}
			}
		},
		drawCallback: function () {
			$(this).find('td.dataTables_empty, td.dt-empty').html(serverMsg);
			const api = this.api();
			const rows = api.rows({ page: 'current' });
			const commonColumns = [0, 1, 2, 3, 4];
			let currentPatientId = null;
			let firstRowCells = null;

			rows.every(function () {
				const rowData = this.data();
				const rowCells = Array.from(this.node().cells);
				const patientId = String(rowData[0]);

				if (patientId !== currentPatientId) {
					currentPatientId = patientId;
					firstRowCells = rowCells;
					return;
				}

				commonColumns.forEach(function (columnIndex) {
					firstRowCells[columnIndex].rowSpan += 1;
					rowCells[columnIndex].remove();
				});
			});
		},
		"initComplete": initCompleteFun("#therapyTrackerDatatable", {
			serachFields: [1, 2],
			serachInputFields: { 2: 4},
			serachSelectFields: { 1: '#allBranch'}
		})
	});
	const $therapyTrackerFilter = $('#therapyTrackerDatatable_filter, #therapyTrackerDatatable_wrapper .dt-search').first();
	$therapyTrackerFilter.children('label').remove();
	$therapyTrackerFilter.append(
		`<div class="therapyTrackerControls d-flex">
				<div class='mr-2 d-flex align-items-end'>
					<button class='btn btn-success customPopup text-light' data-id='' data-url='patientops/tracker/exportTrackerReport'>Export</button>
				</div>
				<div class='mr-2'>
					<label class='m-0'>Status</label>
					<div style='display: flex; align-items: end; width: 150px;'>
						<select class='form-control p-1 cursor-pointer' id='statusDatatable'>
							<option class="dropdown-item" value='pending'>Pending</option>
							<option class="dropdown-item" value='assign'>Assign</option>
							<option class="dropdown-item" value='complete'>Complete</option>
						</select>
					</div>
				</div>
				<div class="selectBranch w-100">
					<label class='m-0'>Date</label>
					<input name="dates" class="form-control w-100 ml-0" />
				</div>
				<div class='ml-2' style='display: flex; align-items: end;'>
					<button type="button" class="btn btn-success text-light" id="resetDatatable">Reset</button>
				</div>
			</div>`
	);
	$('#statusDatatable').val(status).on('change', function () {
		const url = new URL(window.location.href);
		url.searchParams.set('status', this.value);
		window.location.href = url.toString();
	});
	initDateRange(0, {
		minDate: moment('02-11-2026', 'DD-MM-YYYY'),
		maxSpan: {
			months: 3
    	}
	});

	if (therapyDateSearch) {
		const dateInput = $('input[name="dates"]');
		const displayDateRange = therapyStartDate.format('MMMM D, YYYY') + ' - ' + therapyEndDate.format('MMMM D, YYYY');
		$(document).ready(function () {
			dateInput.val(displayDateRange);
			if (dateInput.data('daterangepicker')) {
				dateInput.data('daterangepicker').setStartDate(therapyStartDate);
				dateInput.data('daterangepicker').setEndDate(therapyEndDate);
			}
		});
	}

	$('input[name="dates"]').on('apply.daterangepicker.therapyTrackerDate', function (ev, picker) {
		const startDate = picker.startDate.format('MMMM D, YYYY');
		const endDate = picker.endDate.format('MMMM D, YYYY');
		therapyDateSearch = startDate + '__' + endDate;

		const url = new URL(window.location.href);
		url.searchParams.set('therapyStart', startDate);
		url.searchParams.set('therapyEnd', endDate);
		window.history.replaceState({}, '', url.toString());
	});

	$(document).on('click.therapyTrackerDate', '#resetDatatable', function () {
		therapyDateSearch = '';
		const url = new URL(window.location.href);
		url.searchParams.delete('therapyStart');
		url.searchParams.delete('therapyEnd');
		window.history.replaceState({}, '', url.toString());
	});

	initOnClickEvent(therapyTrackerDatatable, '#therapyTrackerDatatable', {branchId: 1});

	$(document).on('click', '.js-discharge-confirm', function (event) {
		event.preventDefault();
		let data = $(this).data();
        let url = `${baseUrl}patientops/tracker/completePendingTherapy?${$.param(data)}`;
		Swal.fire({
			title: 'Are you sure?',
			text: 'इस दिन मरीज की थेरेपी नहीं हुई। क्या आप इस तारीख को Complete करना चाहते हैं?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Mark as Complete',
			cancelButtonText: 'No'
		}).then(function (result) {
			if (!result.isConfirmed) {
				return;
			}
			$.ajax({
				url: url,
				type: 'POST',
			}).done(function () {
				therapyTrackerDatatable.ajax.reload(null, false);
			}).fail(function () {
				Swal.fire({
					title: 'Error',
					text: 'Request failed. Please try again.',
					icon: 'error'
				});
			});
		});
	});

	$(document).on('click', '.therapyRollBack', function (event) {
		event.preventDefault();
		let data = $(this).data();
        let url = `${baseUrl}patientops/tracker/therapyRollBack?${$.param(data)}`;
		Swal.fire({
			title: 'Are you sure?',
			text: "क्या आप इस तारीख को Complete से हटाकर वापस Assign करना चाहते हैं?",
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Rollback',
			cancelButtonText: 'No'
		}).then(function (result) {
			if (!result.isConfirmed) {
				return;
			}
			$.ajax({
				url: url,
				type: 'POST',
			}).done(function () {
				therapyTrackerDatatable.ajax.reload(null, false);
			}).fail(function () {
				Swal.fire({
					title: 'Error',
					text: 'Request failed. Please try again.',
					icon: 'error'
				});
			});
		});
	});

}

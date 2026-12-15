<script>

$( ".datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
});

$(".pre_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	onSelect: function(startDate, inst)
		{
		var endDate=$(".pre_end_datepicker").val();
		if(new Date(startDate) > new Date(endDate))
			{
			alert("Start Date must be less then end date");
			$(".pre_datepicker").val('');
		}
		}
});

$(".pre_end_datepicker" ).datepicker({
	dateFormat: "yy-mm-dd",
	changeYear: true,
	changeMonth: true,
	minDate: 0,
	showOn: 'button',
	buttonText: 'Show Date',
	buttonImageOnly: true,
	buttonImage: '<?php echo base_url(); ?>public/datepicker/images/calendar.gif',
	onSelect: function(endDate, inst)
	{
	var startDate=$(".pre_datepicker").val();
	if(new Date(endDate) < new Date(startDate))
		{
		alert("End Date must be greater then start date");
		$(".pre_end_datepicker").val('');
		}
	}
});

const currentTimeFormatted = () => {
    var currentTime = new Date();
    var hours = currentTime.getHours();
    var minutes = currentTime.getMinutes();
    var ampm = hours >= 12 ? 'pm' : 'am';
    hours = hours % 12;
    hours = hours ? hours : 12;
    minutes = minutes < 10 ? '0' + minutes : minutes;
    return hours + ':' + minutes + ' ' + ampm;
};

$('#time_slot').timepicker({
    timeFormat: 'h:mm p',   
    interval: 30,           
    minTime: '10:00am',     
    maxTime: '6:00pm',      
    defaultTime: currentTimeFormatted(),
    startTime: '10:00am',   
    dynamic: false,         
    dropdown: true,         
    scrollbar: true,        
    change: function(time) {
        var hours = time.getHours();
        var minutes = time.getMinutes();
        var formattedTime = (hours < 10 ? '0' + hours : hours) + ':' + (minutes < 10 ? '0' + minutes : minutes);
        $('#time_slot').val(formattedTime);
    }
});



if( $('#registrationDatatable').length || $('#preBookingDatatable').length || $('#myFollowupDatatable').length ){

		var limitDays = 30;
		var start = moment().subtract(limitDays, 'days');
		var end = moment();

		$('input[name="dates"]').each(function() {
			$(this).daterangepicker({
				autoUpdateInput: false,
				locale: {
					format: 'MMMM D, YYYY'
				},
				startDate: start,
				endDate: end,
				drops: 'up',
				ranges: {
					'Today': [moment(), moment()],
					'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
					'Last 7 Days': [moment().subtract(6, 'days'), moment()],
					'Last 30 Days': [moment().subtract(29, 'days'), moment()],
					'This Month': [moment().startOf('month'), moment().endOf('month')],
					'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
				}
			}, function(start, end) {
				$(this.element).val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
			});

			// Initialize the callback for each calendar input
			cb.call(this, start, end);
		});

		function cb(start, end) {
			$(this).val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
		}

		function debounce(func, delay) {
			let timeoutId;
			return function() {
			clearTimeout(timeoutId);
			timeoutId = setTimeout(() => {
				func.apply(this, arguments);
			}, delay);
			};
		}

		$(document).ready(function(){
			$('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
			$('.select2Branch').val('').trigger('change');
			$('.select2Doctor').val('').trigger('change');
		});

		var select2Branch = $('.select2Branch').select2();
		var select2Doctor = $('.select2Doctor').select2();


		if( $('#registrationDatatable').length ){
			let registerDatatable = $('#registrationDatatable').DataTable({
				"serverSide": true,
				processing: true,
				stateSave: true ,
				"ordering": false,
				order: [
					[1, 'desc'],
				],
				"ajax": {
					"url"  : `${baseUrl}team/FollowLeads/registrationDatatable`,
					"type" : "GET"
				},
				"initComplete": function () {
					$('.datatableSkalton table').hide();
					$('#registerDatatable').show();

					this.api()
						.columns([1, 2])
						.every(function () {
							let column = this;
							let indexNumber = column.index();

							let onlySearchFiled = [1, 2];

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
										lengthValue = 4;
									}else if( indexNumber == 1 ){
										lengthValue = 7;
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
					registerDatatable.columns(columnindex).search('').draw();
				}
				$(this).hide();
			})
			$('#registrationDatatable').closest('.card-body').find('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
				$(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
				registerDatatable.columns(5).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
			});

			$('.select2Branch').on('select2:select', function (e) {
				var data = e.params.data.id;
				registerDatatable.columns(1).search(data).draw();
			});

			$(document).on('click', '#resetOpdDatatable', function(){
				localStorage.clear();
				$('#registrationDatatable').closest('.card-body').find('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
				$('.select2Branch').val('').trigger('change');
				$('.select2Doctor').val('').trigger('change');
				$('.SerachDatatableFilter').children('input').val('');
				$('.SerachDatatableFilter .clearField').hide();
				registerDatatable.columns([1, 2, 5]).search('').draw();
			})
		
			$(window).on('load', function() {
				localStorage.clear();
				$('#registrationDatatable_processing').hide();
				let checkValueExist = [1, 2, 5];
				let drawColumn = [];
				for( let value of checkValueExist ){
					if( registerDatatable.columns(value).search()[0] != '' ){
							drawColumn.push(value)
					}
				}
				if( drawColumn.length > 0 ){
					registerDatatable.columns(drawColumn).search('').draw();
				}
			});

		}

		if( $('#preBookingDatatable').length ){
			let bookingDatatable = $('#preBookingDatatable').DataTable({
				"serverSide": true,
				processing: true,
				stateSave: true ,
				"ordering": false,
				order: [
					[1, 'desc'],
				],
				"ajax": {
					"url"  : `${baseUrl}team/FollowLeads/preBookDatatable`,
					"type" : "GET"
				},
				"initComplete": function () {
					$('.datatableSkalton table').hide();
					$('#preBookingDatatable').show();

				this.api()
					.columns([1, 2, 6])
					.every(function () {
						let column = this;
						let indexNumber = column.index();

						let onlySearchFiled = [1, 2];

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
								if( indexNumber == 1 ){
									lengthValue = 4;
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
					bookingDatatable.columns(columnindex).search('').draw();
				}
				$(this).hide();
			})


			$('#preBookingDatatable').closest('.card-body').find('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
				$(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
				bookingDatatable.columns(6).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
			});

			$('.select2Branch').on('select2:select', function (e) {
				var data = e.params.data.id;
				bookingDatatable.columns(3).search(data).draw();
			});

			$(document).on('click', '#resetOpdDatatable', function(){
				localStorage.clear();
				$('#preBookingDatatable').closest('.card-body').find('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
				$('.select2Branch').val('').trigger('change');
				$('.select2Doctor').val('').trigger('change');
				$('.SerachDatatableFilter').children('input').val('');
				$('.SerachDatatableFilter .clearField').hide();
				bookingDatatable.columns([1, 2, 3, 4]).search('').draw();
			})
			
			$(window).on('load', function() {
			localStorage.clear();
			$('#preBookingDatatable_processing').hide();
			let checkValueExist = [1, 2, 3, 4, 6];
			let drawColumn = [];
			for( let value of checkValueExist ){
				if( bookingDatatable.columns(value).search()[0] != '' ){
						drawColumn.push(value)
				}
			}
			if( drawColumn.length > 0 ){
				bookingDatatable.columns(drawColumn).search('').draw();
			}
			});
		}
				
			if($('#myFollowupDatatable').length){
				let myFollowupDatatable = $('#myFollowupDatatable').DataTable({
				"serverSide": true,
				processing: true,
				stateSave: true ,
				"ordering": false,
				order: [
					[1, 'desc'],
				],
				"ajax": {
					"url"  : `${baseUrl}team/FollowLeads/followStatusDatatable`,
					"type" : "GET"
				},
				"initComplete": function () {
					$('.datatableSkalton table').hide();
					$('#preBookingDatatable').show();

				this.api()
					.columns([1, 2, 4, 6])
					.every(function () {
						let column = this;
						let indexNumber = column.index();

						let onlySearchFiled = [1, 2];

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
								if( indexNumber == 1 ){
									lengthValue = 4;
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

						let dropDownSelect = [4];
						if( dropDownSelect.includes(indexNumber) ){
							let div = document.createElement('div');
							div.style.width = "170px";
							let select = document.createElement('select');
							
							var selectClass = 'select2Doctor';
							var allOptionVal = $('#desposition').val();
							if( indexNumber == 4 ){
								selectClass = 'select2Doctor';
								allOptionVal = $('#desposition').val();
							}
							select.className = selectClass;
							if( allOptionVal !== '' ){
								allOptionVal = JSON.parse(allOptionVal)

								delete allOptionVal[0];
								delete allOptionVal["Confirm Followup"];
								
								
								let option = document.createElement("option");
								option.text = "..Select..";
								option.value = "";
								select.appendChild(option);
								for (let element in allOptionVal) {
									let optGroups = document.createElement('optgroup');
									optGroups.label = element;
									allOptionVal[element].forEach(value => {
										option = document.createElement('option');
										option.text = value;
										option.value = value;
										optGroups.appendChild(option);
									});
									//option.appendChild(optGroups);
									select.appendChild(optGroups);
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
					myFollowupDatatable.columns(columnindex).search('').draw();
				}
				$(this).hide();
			})


			$('#myFollowupDatatable').closest('.card-body').find('input[name="dates"]').on('apply.daterangepicker', function(ev, picker) {
				$(this).val(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));
				myFollowupDatatable.columns(6).search(picker.startDate.format('MMMM D, YYYY') + '__' + picker.endDate.format('MMMM D, YYYY')).draw();
			});

			$('.select2Doctor').on('select2:select', function (e) {
				var data = e.params.data.id;
				myFollowupDatatable.columns(4).search(data).draw();
			});

			$(document).on('click', '#resetOpdDatatable', function(){
				localStorage.clear();
				$('#preBookingDatatable').closest('.card-body').find('input[name="dates"]').val(moment().subtract(limitDays, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
				$('.select2Branch').val('').trigger('change');
				$('.select2Doctor').val('').trigger('change');
				$('.SerachDatatableFilter').children('input').val('');
				$('.SerachDatatableFilter .clearField').hide();
				myFollowupDatatable.columns([1, 2, 3, 4]).search('').draw();
			})
			
			$(window).on('load', function() {
				localStorage.clear();
				$('#myFollowupDatatable_processing').hide();
				let checkValueExist = [1, 2, 3, 4, 6];
				let drawColumn = [];
				for( let value of checkValueExist ){
					if( myFollowupDatatable.columns(value).search()[0] != '' ){
							drawColumn.push(value)
					}
				}
				if( drawColumn.length > 0 ){
					myFollowupDatatable.columns(drawColumn).search('').draw();
				}
			});

			}
		}
		
</script>
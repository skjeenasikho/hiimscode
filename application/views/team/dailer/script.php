
<script src="<?php echo base_url(); ?>public/datepicker/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>

<script>

    const eventStore = async (event, data) => {
        if( typeof data.event == 'undefined' ){
            data.event = data.type
        }
        let eventName = ['new_call', 'call_completed', 'newcallrecieved', 'callhangup'];
        if( eventName.includes(event) ){
            await fetch(`<?= base_url('team/FollowLeads/storeEventResponse') ?>`, {
                method: 'post',
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify(data)
            });

			if(event == 'new_call' ){
				preBookinContactNumber(data.phone_number);
			}

			if(event == 'call_completed'){
				fetchTheCall(data);
			}

        }
    }

	const fetchTheCall = (data) => {
		let phone = data?.customer_number
		$('#notFoundLi').remove();
		$('.call-history-ul').prepend(`<li>
			<div class="callerImg mr-2">
				<img src="<?= base_url('team/FollowLeads/callListIcon') ?>" style="width: 30px" />
			</div>
			<div class="callDetail">
				<div class="callerName">
					New caller
				</div>
				<span class='text-primary callerNumber' data-id='${data?.customer_number}'>${data?.customer_number}</span>
			</div>
			<div class="callDuration" >
				<div class="numbers"><span>${data?.duration}</span></div>
			</div>
			<div class="telephoneImg mr-2">
				<div class="callDialericon text-center cursor-pointer cursor-pointer" phone="${phone}" onclick="clickToCall(this)">
					<img src="<?= base_url('team/FollowLeads/telephoneIcon') ?>" style="width: 20px" />
				</div>
			</div>
		</li>`);
	}

	const clickToCall = (current) => {
		let phone = current.getAttribute('phone');
		let firstname = current.getAttribute('caller-name');
		Swal.fire({
		title: "Do you want to call this caller?",
		showCancelButton: true,
		confirmButtonText: "Call",
		}).then((result) => {
			if (result.isConfirmed) {
				let iframe = document.getElementById('dialerFrame')
				iframe.contentWindow.postMessage({
						"type": "click_to_call",
						"data": {
							//"phone_number": atob(phone)
							"phone_number": phone
						}
					}, '*'); 
			}
		});
	}

	const logout = () => {
		let iframe = document.getElementById('dialerFrame')
		iframe.contentWindow.postMessage({
				"type": "user_logout"
			}, '*'); 
	}
	


    const isValidJSON = (jsonString) => {
        try {
            return JSON.parse(jsonString);
        } catch (e) {
            return false;
        }
    }

    window.addEventListener('message', function(event) {
        if (event.origin !== 'https://jeenasikho.smartpingcc.io') {
            return;
        }
        let data = isValidJSON(event.data);
		localStorage.setItem('dialerEvents', JSON.stringify(data));
        if(data){
            let findEvent;
            if( data?.event ){
                findEvent = data?.event;
            }else{
                findEvent = data?.type;
            }
            eventStore(findEvent, data);
        }

    });



    $('.select_search').select2();
    $('.select_dialer_branch').select2();
   
   
	document.addEventListener("keyup", function(event) {
		if (event.target && event.target.id === "pre_booking_contact_number") {
			var contactValue = event.target.value;
			validate(event);
			preBookinContactNumber(contactValue);
		}
	});


	const isWhatsappSame = (event) => {
		let whatsapp_number = document.querySelector('input[name="whatsapp_number"]');
		whatsapp_number.value = "";
		whatsapp_number.removeAttribute('data-whatsapp');
		if( event.target.checked ){
			let contactValue = document.getElementById('phoneIcon').getAttribute('phone');
			whatsapp_number.value = contactValue.toString();
			whatsapp_number.setAttribute('data-whatsapp', contactValue);
		}
	}

	const validate = (evt) => {
		var theEvent = evt || window.event;
		if (theEvent.type === 'paste') {
			key = event.clipboardData.getData('text/plain');
		} else {
			var key = theEvent.keyCode || theEvent.which;
			key = String.fromCharCode(key);
		}
		var regex = /[0-9]|\./;
		if( !regex.test(key) ) {
			theEvent.returnValue = false;
			if(theEvent.preventDefault) theEvent.preventDefault();
		}
	}

	document.addEventListener('click', function(event) {
		if (event.target && event.target.classList.contains('kanSoftOrderByNumber')) {
			const preBookingContact = document.getElementById('pre_booking_contact_number');
			preBookingContact.setAttribute('phone', event.target.dataset.id);
			preBookingContact.value = event.target.textContent.trim();
			//preBookinContactNumber(atob(event.target.dataset.id), event.target);
			preBookinContactNumber(event.target.dataset.id, event.target);
		}
	});

	document.addEventListener('change', function(event){
		if(event.target ){
			let val = event.target.value;
			
			if(event.target.getAttribute('name') === "disposition_level_1")	{
				__disposition_level_1(event, val)
			}

			if(event.target.getAttribute('name') === "disposition_level_2")	{
				console.log('disposition_level_2');
				__disposition_level_2(event, val);		
			}

			if (event.target && event.target.id === "sameNumber") {
				isWhatsappSame(event)
			}

			
		}
	})

	const __disposition_level_1 = (event, val) => {
		document.getElementById('appointment_date').style.display = 'none';
		document.querySelector('input[name="function"]').value = 'submitFollowUp';
		let selectElem = document.querySelector('select[name="disposition_level_2"]');
		selectElem.innerHTML = '';
		let desposition = JSON.parse(document.getElementById('desposition').value);
		let options = desposition[val];
		selectElem.appendChild(new Option('--Select--'));
		options.forEach(element => {
			selectElem.appendChild(new Option(element, element));
		});	
	}

	const __disposition_level_2 = (event, val) => {
		let options = <?= json_encode(DISPOSITION['Confirm Followup']) ?>;
		if (options.includes(val)) {
			document.getElementById('appointment_date').style.display = 'block';
			document.querySelector('input[name="function"]').value = 'preBooking';
		} else {
			document.getElementById('appointment_date').style.display = 'none';
			document.querySelector('input[name="function"]').value = 'submitFollowUp';
		}		
	}

	const __removeCard = (event, val) => {
		event.target.closest('.card').remove();
	}
	

	const preBookinContactNumber = (contactValue, onFollow = '') => {
		let oldText = '';
		if(onFollow){
			oldText = $(onFollow).text();
		}

		if(contactValue.length == 10){
			$("#phone_error").html("");
			

			//$("#pre_booking_contact_number").val(contactValue.toString().replace(/^(\d{5})/, 'XXXXX'));
			
			$("#pre_booking_contact_number").val(contactValue.toString());	

			$.ajax({
				url: "<?php echo base_url('team/ajaxdata/check_kansoft_order_history_byphone') ?>",
				type: "get",
				dataType: "json",
				beforeSend: function(){
					// $('#loadSpinner').show();
					$('.loader-container').show();
					$('#pills-kansofthistory').find('#skeleton').show()
				},
				data: {contact_number:contactValue, "<?php echo $this->security->get_csrf_token_name(); ?>" : "<?php echo $this->security->get_csrf_hash(); ?>"},
				success: function (response) {
					let html = '<div class="card" style="padding: 8px 15px 0px 15px;">';
					$('#preBook input[name="whatsapp_number"]').val('');
					$('#preBook #sameNumber').prop('checked', false);
					$('input[name="disposition_level_1"]').val('');
					$('input[name="disposition_level_2"]').val('');
					$('input[name="disposition_level_1"]').prop('selected', false);
					$('input[name="disposition_level_2"]').prop('selected', false);
					$('.textareaTag').val('');
					$('.textareaTag').text('');
					$('.select_dialer_branch').val('').trigger('change');
					if(response){
					    console.log('kansoft', response);
						var lastItem = response.reverse()[0];
						$('#patient').val(lastItem?.customeR_NAME);
						$('#pin_code').val(lastItem?.pincode);
						    
						$('#height').val(lastItem?.height);
						$('#weight').val(lastItem?.weight);
						
						$('textarea[name=diseases]').val(response?.map(items => items?.disease ).join(', '));
						$('textarea[name=diseases]').text(response?.map(items => items?.disease ).join(', '));
						
						$('#patient_state').append('<option value="' + lastItem?.state + '" selected>' + lastItem?.state + '</option>');
						$('#patient_city').append('<option value="' + lastItem?.district + '" selected>' + lastItem?.district + '</option>');
						$('#patient_tehsil').append('<option value="' + lastItem?.tehsil + '" selected>' + lastItem?.tehsil + '</option>');
						$('#address').val(lastItem?.customeR_ADDRESS);
						
						html += "<div class='card-header text-center' >Patient orders list</div>";
						html += "<table class='table activate-select dt-responsive nowrap table-bordered dtr-inline dataTable' id='kansoftOrdersTable'>";
						html += "<thead><th>Enq NO</th><th>Order NO</th><th>Disposition</th><th>CC Name</th><th>Agent Remark</th><th>AV Remark</th><th>Customer Name</th><th>District</th><th>Pincode</th><th>Price</th><th>Scheme Name</th><th>Dealer Code</th><th>Scheme Code</th><th>Dealer Status</th><th>Order Date</th><th>State</th><th>Tehsil</th></thead>";
						html += "<tbody>";
						
						$.each(response, function(index, value) {
						    let color = (value['orderStatus'] == 'DELIVERED')?'background:#d4edda; border: 1px solid #155724;':'';
							html += "<tr style='" + color + "'><td>"+value['enquiry_No']+"</td><td>"+value['orderNumber']+"</td><td>"+value['dispositioN_NAME']+"</td><td>"+value['cC_Name']+"</td><td>"+value['agent_remark']+"</td><td>"+value['aV_REMARK']+"</td><td>"+value['customeR_NAME']+"</td><td>"+value['district']+"</td><td>"+value['pincode']+"</td><td>"+value['orderPrice']+"</td><td>"+value['scheme_Name']+"</td><td>"+value['dealer_code']+"</td><td>"+value['schemeCode']+"</td><td>"+value['orderStatus']+"</td><td>"+value['orderDate']+"</td><td>"+value['state']+"</td><td>"+value['tehsil']+"</td></tr>";
						});
						html += "</tbody></table>";
						html += "</div>";
						$('#pills-kansofthistory').html(html);
						$('#kansoftOrdersTable').DataTable({searching: false,ordering:  false, "lengthChange": false});
						
						if(onFollow !== ''){
							$(onFollow).html(oldText);
						}else{
							$('#pre_booking_contact_number').siblings('span').hide();
						}
						$('#phoneIcon').show();
						$('#phoneIcon').attr('phone', contactValue.trim());
						//$('#loadSpinner').hide();
						$('.loader-container').hide();
						$('#pills-kansofthistory').find('#skeleton').hide()
					}else{
						$("#pre_booking_contact_number").css('border', '1px solid #dbdbdb');
						$("#phone_error").html("");
						$('#phoneIcon').show();
						$('#phoneIcon').attr('phone', contactValue.trim());
						//$('#loadSpinner').hide();
						$('.loader-container').hide();
						$('#pills-kansofthistory').find('#skeleton').hide()
						//$("#pre_booking_contact_number").val(contactValue.trim().toString().replace(/^(\d{5})/, 'XXXXX'));
						$("#pre_booking_contact_number").val(contactValue.trim().toString());
						$('#kansoftPreOrder').html('<table class="table text-center table-bordered"><tr><td>No Order Found</td></tr></table>');
					}
					
				}
			}); 
		}else{
			$("#pre_booking_contact_number").css('border', '1px solid red');
			$("#phone_error").html("Phone number must be 10 digits");
			$('#phoneIcon').hide();
			//$('#loadSpinner').hide();
			$('.loader-container').hide();
			$('#pills-kansofthistory').find('#skeleton').hide()
			return false;
		}

		var firstTabEl = document.querySelector('a[href="#pills-kansofthistory"]')
		var firstTab = new bootstrap.Tab(firstTabEl)
		firstTab.show();
	}

	$(document).on('click', '.closeBooking', function(){
		$(this).closest('.card').remove();
	})
		
	

	let preBook = document.getElementById('submitPreBook');

	if( preBook ){
		preBook.addEventListener('click', function(e){
			e.preventDefault();

			let formError = document.getElementById('form-error');
			if(formError){
				formError.remove();
			}
			let form = this.closest('form');
			let inputs = form.querySelectorAll('input, select, textarea');
			let isError = false;
			let textError = '';
			inputs.forEach(value => {
				if(value.hasAttribute('required') ){
					if(value.value == ''){
						isError = true;
						textError = 'Please fill all required fields.';
						value.style.cssText = `border: 1px solid #dc3545;`
						return;
					}
				}
			});
			    
			let phoneIcon = document.getElementById('phoneIcon');
			if(phoneIcon){
				//if( !/^\d{10}$/.test(atob(phoneIcon.getAttribute('phone').trim()))){
				if( !/^\d{10}$/.test(phoneIcon.getAttribute('phone').trim())){
					console.log('comm', 'ddd');
					isError = true;
					textError = 'Please ensure the contact number is 10 digits.';
					return;
				}
			}
			
			console.log('isError', isError);
			if(isError){
				console.log('isError in if', isError);
				let span = document.createElement('div');
				span.setAttribute('id', 'form-error');
				span.classList.add('form-error');
				span.innerHTML = `<i class="fa fa-times" aria-hidden="true"></i> ${textError}`;
				this.parentNode.prepend(span); 
				return;
			}

		
			let formData = new FormData(form);
			fetch(`<?= base_url('team/FollowLeads/submitAgentDisposition') ?>`, {
				headers: {
					"Content-Type": "application/json"
				},
				method: 'POST',
				body: JSON.stringify(Object.fromEntries(formData.entries())) // Convert FormData to JSON
			})
			.then(res => res.json())
			.then(res => {
				let icon = `fa fa-times`;
				let classAdd = 'form-error'
				if( res.status ){
					icon = `fa fa-check`;
					classAdd = 'form-check'
				}
				let span = document.createElement('div');
				span.classList.add(classAdd);
				span.innerHTML = `<i class="${icon}" aria-hidden="true"></i> ${res.message}`;
				this.parentNode.prepend(span); 
				setTimeout(function(){
					span.remove();
				}, 3000)
				let allInput = document.querySelectorAll('input');
				if( allInput ){
					allInput.forEach(element => {
						if (element.type !== 'hidden' && element.id !== 'time_slot' && element.id !== 'date_app' ){
							element.value = '';
						}
					})
				}

				let allSelect = document.querySelectorAll('select');
				if( allSelect ){
					allSelect.forEach(element => {
						element.selectedIndex = 0
					})
				}
				$('.textareaTag').val('');
				$('.textareaTag').text('');
				
				$('.select_dialer_branch').select2().change();
				$('#appointment_date').hide();

			})
			.catch(error => console.error('Error:', error));
			
		})
	}


	let allInputs  = document.querySelectorAll('#preBook input');
	if(allInputs){
		allInputs.forEach(element => {
			element.addEventListener('keyup', function(){
				changeBorder(element);
			}) 
		});
	}

	let allSelect  = document.querySelectorAll('#preBook select');
	if(allSelect){
		allSelect.forEach(element => {
			element.addEventListener('change', function(){
				changeBorder(element);
			}) 
		});
	}

	const changeBorder = (element, event) => {
		if(element.value !== ''){
			element.style.cssText = "border-color: #dbdbdb";
		}else{
			element.style.cssText = "border-color: #dc3545";
		}
	}

	document.getElementById('resetPreBook').addEventListener('click', function(){
		let input = document.querySelectorAll('#preBook input');
		input.forEach(element => {
			element.value = '';
		});
		let select = document.querySelectorAll('#preBook select');
		select.forEach(element => {
			element.selectedIndex = 0; 
		});
	});

	let returnCallByAgant = document.getElementsByClassName('returnCallByAgant');
	if(returnCallByAgant){
		for(let i = 0; i < returnCallByAgant.length; i++){
			returnCallByAgant[i].addEventListener('click', function(){
				clickToCall(this);
			})
		}
	}

	$(document).on('change', '.select_dialer_branch', function(e){
		let selectedValue = $(this).find('option:selected').val();
		if(selectedValue){
			$.ajax({
				url: `${baseUrl}/team/FollowLeads/branchAddress`,
				method: 'POST',
				data: {id: selectedValue},
				beforeSend: function() {
					$('.loader-container').show();
				},
				error: (error) => console.log(error),
				success: (data) => {
					let details = isValidJSON(data);
					if(details){
						$('#pin_code').val(details.pin_code);
						$('#address').val(details.address);
						setTimeout(function(){
							$('#pin_code').trigger('keyup');
						},200);

					}
				},
				complete: function() {
					$('.loader-container').hide();
				}
			})
		}
	})


</script>
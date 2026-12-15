<div className="card position-relative">
    { loading ? <div className="loader"></div> :''}
    <div  className={`card-body ${loading ? 'formSubmition' : ''}`}  style={{padding: '8px 15px 10px 15px'}}>
        <form onSubmit={handleSubmit(onSubmit)}>
            <div className='row'>
                <div class='col-md-12'>
                    <Button type="button" label="Back" severity="Primary" raised onClick={(e) => window.history.back() } />
                    <a href="<?= base_url('team/FollowLeads/login') ?>" class='nav-link' style={{float: "right", color: "red", fontWeight:"900"}}>Login</a>
                </div>
                <div className='col-md-3'>
                    <label for="contact_number" class="control-label">Contact Number <span class="text-danger">*</span></label>
                    <Controller
                        name="contact_number"
                        control={control}
                        rules={{ required: true, minLength:10, maxLength:10 }}
                        render={({ field,fieldState }) => 
                                <InputText maxLength="10" className={classNames({ 'p-invalid': fieldState.error })} locale="en-IN" id="contact_number" name="contact_number" value={fields?.contact_number || ''}  onChange={(e) => { onInputChange(e); field.onChange(e.target.value); commingPhoneNumber(e.target.value)  }} />
                        }
                    />
                </div>
                <div className='col-md-3'>
                    <label for="contact_number" class="control-label">Whatsapp Number <span class="text-danger">*</span></label>
                    <div className="p-inputgroup flex-1">
                        <span className="p-inputgroup-addon">
                            <Checkbox checked={isSameWhatsapp} onChange={(e) => {handleSameNumber(!isSameWhatsapp,'whatsapp_number')  } } />
                        </span>
                        <Controller
                            name="whatsapp_number"
                            control={control}
                            rules={{ required: true, minLength:10 }}
                            render={({ field,fieldState }) => 
                                <InputText maxLength="10" className={classNames({ 'p-invalid': fieldState.error })} locale="en-IN" id="whatsapp_number" name="whatsapp_number" value={fields?.whatsapp_number || ''}  onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }} />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="Patient" class="control-label">Patient Name <span class="text-danger">*</span></label>
                    <div className="p-inputgroup flex-1">
                        <Controller
                            name="patient"
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <InputText  className={classNames({ 'p-invalid': fieldState.error })} locale="en-IN" id="patient" name="patient" value={fields?.patient || ''}  onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }} />
                            }
                        />
                    </div>
                </div>
                <div className='col-md-3'>
                    <label for="contact_number" class="control-label">Alternate Number</label>
                    <div className="p-inputgroup flex-1">
                        <span className="p-inputgroup-addon">
                            <Checkbox checked={isSameAlternate} onChange={(e) => {handleSameNumber(!isSameAlternate, 'alternate_number') } } />
                        </span>
                        <Controller
                            name="alternate_number" 
                            control={control}
                            rules={{ required: false}}
                            render={({ field,fieldState }) => 
                                <InputText  className={classNames({ 'p-invalid': fieldState.error })} locale="en-IN" id="alternate_number" name="alternate_number" value={fields?.alternate_number || ''}  onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }} />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="gender" class="control-label">Gender</label>
                    <div>
                        <Controller
                            name="gender" 
                            control={control}
                            render={({ field,fieldState }) => 
                                <Dropdown name="gender" value={fields?.gender || '' } onChange={(e) => { onSelectChange(e, 'gender'); field.onChange(e.value) }} options={[{name:'Male', code: 'male'}, {name:'Female', code: 'female'}]} optionLabel="name" 
                                    placeholder="--Select--" />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">Age</label>
                    <div class=''>
                        <Controller
                            name="patient_age"
                            control={control}
                            render={({ field,fieldState }) => 
                                <InputNumber inputStyle={{ width: "100%" }}  id="patient_age" name="patient_age" value={fields?.patient_age || null }  onChange={(e) => { onSelectChange(e, 'patient_age'); field.onChange(e.value) }} useGrouping={false} />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-1">
                    <label for="patient_age" class="control-label">Height</label>
                    <div class=''>
                        <Controller
                            name="height"
                            control={control}
                            render={({ field,fieldState }) => 
                                <InputNumber inputStyle={{ width: "100%" }}  id="height" name="height" value={fields?.height || null }  onChange={(e) => { onSelectChange(e, 'height'); field.onChange(e.value) }} useGrouping={false} />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-1">
                    <label for="weight" class="control-label">Weight</label>
                    <div class=''>
                        <Controller
                            name="weight"
                            control={control}
                            render={({ field,fieldState }) => 
                                <InputNumber inputStyle={{ width: "100%" }}  id="weight" name="weight" value={fields?.weight || null }  onChange={(e) => { onSelectChange(e, 'weight'); field.onChange(e.value) }} useGrouping={false} />
                            }
                        />
                    </div>
                </div>
                <div class="col-md-2">
                    <label for="patient_age" class="control-label">Blood Group</label>
                    <div>
                        <Controller
                                name="blood_group" 
                                control={control}
                                render={({ field,fieldState }) => 
                                    <Dropdown name="blood_group" value={fields?.blood_group || '' } onChange={(e) => { onSelectChange(e, 'blood_group'); field.onChange(e.value) }} options={bloodGroup} optionLabel="name" 
                                        placeholder="--Select--" />
                                }
                        />
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="Branch" class="control-label">Branch <span class="text-danger">*</span></label>
                    <Controller
                            name="branch" 
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <Dropdown 
                                    name="blood_group" 
                                    value={fields?.branch || '' } 
                                    onChange={(e) => { onSelectChange(e, 'branch'); field.onChange(e.value); handleChangeBranch(e.value) }} 
                                    filter 
                                    options={branch} 
                                    optionLabel="name" 
                                    placeholder="--Select--" 
                                    className={classNames({ 'p-invalid': fieldState.error })}
                                
                                />
                            }
                    />
                    
                </div>
                <div class="col-md-3">
                    <label for="pin_code" class="control-label">Pin Code <span class="text-danger">*</span></label>
                    <Controller
                            name="pin_code"
                            control={control}
                            rules={{ required: true, minLength: 6 }}
                            render={({ field,fieldState }) => 
                                <InputNumber className={classNames({ 'p-invalid': fieldState.error })} inputStyle={{ width: "100%" }}  id="pin_code" name="pin_code" value={fields?.pin_code || null}  onChange={(e) => { onSelectChange(e, 'pin_code'); field.onChange(e.value) }} useGrouping={false}  />
                            }
                    />
                </div>
                <div class="col-md-3" id="patient_state_section">
                    <label for="state" class="control-label">State <span class="text-danger">*</span></label>
                    <Controller
                            name="state" 
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <Dropdown 
                                    name="state" 
                                    value={fields?.state || '' } 
                                    onChange={(e) => { onSelectChange(e, 'state'); field.onChange(e.value) }} 
                                    filter 
                                    options={state} 
                                    optionLabel="name" 
                                    placeholder="--Select--" 
                                    className={classNames({ 'p-invalid': fieldState.error })}
                                
                                />
                            }
                    />
                </div>
                <div class="col-md-3">
                    <label for="city" class="control-label">City <span class="text-danger">*</span></label>
                    <Controller
                            name="city" 
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <Dropdown 
                                    name="city" 
                                    value={fields?.city || '' } 
                                    onChange={(e) => { onSelectChange(e, 'city'); field.onChange(e.value) }} 
                                    filter 
                                    options={city} 
                                    optionLabel="name" 
                                    placeholder="--Select--" 
                                    className={classNames({ 'p-invalid': fieldState.error })}
                                
                                />
                            }
                    />
                </div>
                <div class="col-md-3">
                    <label for="address" class="control-label">Address <span class="text-danger">*</span></label>
                    <div>
                        <Controller
                                name="address"
                                control={control}
                                rules={{ required: true }}
                                render={({ field,fieldState }) => 
                                    <InputTextarea className={classNames({ 'p-invalid': fieldState.error })} rows={3} style={{ width: '100%' }} id="address" name="address" value={fields?.address || '' } onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }}  />
                                }
                        />
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="remark" class="control-label">Remark <span class="text-danger">*</span></label>
                    <div class=''>
                        <Controller
                                name="remark"
                                control={control}
                                rules={{ required: true }}
                                render={({ field,fieldState }) => 
                                    <InputTextarea className={classNames({ 'p-invalid': fieldState.error })} rows={3} style={{ width: '100%' }} id="remark" name="remark" value={fields?.remark || '' } onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }}  />
                                }
                        />
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="disease" class="control-label">Disease <span class="text-danger">*</span></label>
                    <div class=''>
                        <Controller
                                name="diseases"
                                control={control}
                                rules={{ required: true }}
                                render={({ field,fieldState }) => 
                                    <InputTextarea  className={classNames({ 'p-invalid': fieldState.error })} rows={3} style={{ width: '100%' }} id="disease" name="diseases" value={fields?.diseases || '' } onChange={(e) => { onInputChange(e); field.onChange(e.target.value) }}  />
                                }
                        />
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Disposition Level 1 <span class="text-danger">*</span></label>
                    <Controller
                            name="disposition_level_1" 
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <Dropdown 
                                    name="disposition_level_1" 
                                    value={fields?.disposition_level_1 || '' } 
                                    onChange={(e) => { onSelectChange(e, 'disposition_level_1'); field.onChange(e.value); handleDispositionLevelTwo(e.value) }} 
                                    options={disLevelOne} 
                                    optionLabel="name" 
                                    placeholder="--Select--" 
                                    className={classNames({ 'p-invalid': fieldState.error })}
                                
                                />
                            }
                    />
                </div>
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Disposition Level 2 <span class="text-danger">*</span></label>
                    <Controller
                            name="disposition_level_2" 
                            control={control}
                            rules={{ required: true }}
                            render={({ field,fieldState }) => 
                                <Dropdown 
                                    name="disposition_level_2" 
                                    value={fields?.disposition_level_2 || '' } 
                                    onChange={(e) => { onSelectChange(e, 'disposition_level_2'); field.onChange(e.value) }} 
                                    options={disLevelTwo} 
                                    optionLabel="name" 
                                    placeholder="--Select--" 
                                    filter
                                    className={classNames({ 'p-invalid': fieldState.error })}
                                
                                />
                            }
                    />
                </div>
                {
                    (fields?.disposition_level_1?.code && fields?.disposition_level_1?.code == 'Confirm Followup')?
                        <div class="col-md-3">
                            <label for="time_slot" class="control-label">Appointment <span class="text-danger">*</span></label>
                            <Calendar value={fields?.appointment_date ? new Date(fields?.appointment_date) : new Date() }  onChange={(e) => { onSelectChange(e, 'appointment_date') }} dateFormat="dd/mm/yy" hourFormat="12" />
                        </div>
                    :''
                }
                
                <div class="col-md-3">
                    <label for="time_slot" class="control-label">Time <span class="text-danger">*</span></label>
                    <Calendar value={fields?.appointment_time ? new Date(fields?.appointment_time) : new Date() }  onChange={(e) => { onSelectChange(e, 'appointment_time') }} timeOnly hourFormat="12" />
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div className="d-flex flex-wrap gap-3" style={{ justifyContent: "end" }} >
                        <div className="m-1">
                        {
                            formResultStatus === 'success' ? (
                                <Message severity="success" text="Form Submit successfully." />
                            ) : formResultStatus === 'error' ? (
                                <Message severity="error" text="Something wrong try again." />
                            ) : null
                        }
                            
                        </div>
                        <div class='m-1'>
                            <Button type="button" label="Reset" severity="danger" raised onClick={(e) => resetFields() } />
                        </div>
                        <div class='m-1'>
                            <Button type="submit" label="Save" severity="success" raised />
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<style>
    .cell-input{
        width: 100%;
        border: none;
        /*margin: 0 1px;*/
    }
    .x_scroller {
        overflow-x: scroll;
        overflow-y:hidden;
        width: 100%;
        white-space: nowrap
    }
    td{
        text-wrap: wrap;
    }
    .vertical-cell{
        text-orientation: mixed;
        text-wrap: nowrap;
        writing-mode: tb-rl;
        transform: rotate(-180deg);
    }
    .standards {
        background-color: white;
    }
    hr{
        margin: 1px 0px;
        border-block-color: black;
    }
    .standards_input{
        border: none;
        background-color: inherit;
        padding: 0;
        text-align: center;
    }
</style>
<style>
    * {
        -webkit-print-color-adjust: exact !important;   /* Chrome, Safari, Edge */
        color-adjust: exact !important;                 /*Firefox*/
    }
    label{ font-size: 0.8rem; }
    .app-content .wizard.wizard-circle > .steps > ul > li.current ~ li:before, .app-content .wizard.wizard-circle > .steps > ul > li.current ~ li:after, .app-content .wizard.wizard-circle > .steps > ul > li.current:after{ background-color: #fff; }
    p { letter-spacing: inherit; margin-bottom: 0 !important; }
    .custom-control-label{ margin-bottom: 5px;}
    .custom-control-label::after{ top: 0 !important; }
    .skin-square label{ margin-bottom: auto; }
    .bg-dark{ background-color: #d9d9d9 !important; }
    .white{ color: #000 !important;}
    .logo-top{width: 225px; height: 115px; margin-top: -1.5em;}
    .border-dark{ /*padding-top: 3px !important; padding-bottom: 3px !important;*/ }
    .card-body{ padding: 1rem 2rem; }
    .middle{ display: flex; align-items: center; }
    .mid11{ display: flex; align-items: center; }
    .just{ justify-content: center; }
    .noncheckedfrom{ background: url({{asset('app-assets/vendors/css/forms/icheck/square/purple.png')}}) -1px -1px no-repeat; display: inline-block; margin-right: 0.6rem; width: 17px; height: 17px; border: 1px solid #d9d9d9;}
    .noncheckedradiofrom{ background: url({{asset('app-assets/vendors/css/forms/icheck/square/purple.png')}}) -1px -1px no-repeat; display: inline-block; margin-right: 0.6rem; width: 17px; height: 17px; border: 1px solid #d9d9d9; border-radius: 15px;}
    .checked{ background-position: -51px -3px; border-color: #6a5a8c; }
    .mid{ vertical-align: middle; display: flex; padding-top: 3px; padding-bottom: 3px; }
    .text-16, .skin-square label{ font-size: 16px; }
    p.bnew{font-size: 22px !important; font-weight: 600 !important;}
    h1, h2, h3, h4, h5, h6, .h1, .h2, .h3, .h4, .h5, .h6{ color: #000 !important; }
    .h-90{ height: 130px; }
    .h-80{ height: 120px; }
    .h-70{ height: 100px; }
    .h-130{ height: 150px;}
    .h-175{ height: 310px; }
    .hp-250{ height: 250px; }
    .card{ page-break-before: always; counter-increment: page; }
    .inc:after{ content: counter(page) " of " counter(pages); }
    .donw{ max-width: 1150px; height: 1664px; margin: auto; border-radius: 0; box-shadow: none; padding-left: 18px; padding-right: 18px;}
    .emadnew{ font-size: 11px !important; }
    @page{  margin: 0 !important; padding: 0 !important; size: a4;  /* margin-right: 5mm !important; margin-left: 5mm !important;*/ }
</style>
<h6>Step 1</h6>
<fieldset>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-4">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('job_request_id', 'JCF Number') }}
                                @if(isset($model) && request()->routeIs('*.edit', 'publish.*'))
                                    {{ Form::select('job_request_id', ['' => 'Select Value'] + $jobrequests->pluck('code', 'id')->toArray(), null, ['class' => 'form-control', 'id' => 'lcr_1', 'disabled']) }}
                                    {{ Form::hidden('job_request_id', $model->job_request_id) }}
                                @else
                                    {{ Form::select('job_request_id', ['' => 'Select Value'] + $jobrequests->pluck('code', 'id')->toArray(), null, ['class' => 'form-control', 'id' => 'lcr_1', 'required']) }}
                                @endif
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('purchase_order', 'Purchase Order') }}
                                {{ Form::text('purchase_order', isset($model)? $model->job_request->purchase_order: null,['class' => 'form-control', 'placeholder' => 'Purchase Order', 'id' => 'purchaseOrder','disabled']) }}

                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="form-group mb-0">
                            <div class="controls">
                                <label>Report No.</label>
                                <div class="clearfix">
                                    {!! Form::text('precode', isset($model) ? $model->job_request->code : '', [
                                        'id' => 'precode',
                                        'class' => 'form-control pr-0',
                                        'placeholder' => 'Report No',
                                        'required' => 'required',
                                        'disabled' => 'disabled',
                                        'style' => 'width: 83px; float: left;'
                                    ]) !!}

                                    {!! Form::text('code', null, [
                                        'id' => 'code',
                                        'class' => 'form-control pl-0',
                                        'placeholder' => '.',
                                        'required' => 'required',
                                        'readonly' => 'readonly',
                                        'style' => 'width: auto; float: left;'
                                    ]) !!}
                                </div>
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('cliname', 'Name of employer for whom the examination was made') }}
                                {{ Form::text('cliname', null, [
                                    'class' => 'form-control',
                                    'placeholder' => 'Name of employer for whom the examination was made',
                                    'disabled' => 'disabled'
                                ]) }}
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('cliloc', 'Address of premises at examination was made') }}
                                {{ Form::text('cliloc', null, [
                                    'id' => 'cliloc',
                                    'class' => 'form-control',
                                    'placeholder' => 'Address of premises at examination was made',
                                    'disabled' => 'disabled'
                                ]) }}
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-4">
                        <div class="form-group mb-0">
                            <div class="controls">
                                <label>Examination Date</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                                             <span class="input-group-text"><i
                                                                         class="ft-calendar"></i></span>
                                    </div>
                                    {{ Form::text('examination_date', null, ['class' => 'form-control datepicker-default', 'id' => 'examination_date', 'placeholder' => 'Examination Date', 'required']) }}
                                </div>
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('deploc', 'Work location') }}
                                {{ Form::text('deploc', null, [
                                    'id' => 'deploc',
                                    'class' => 'form-control',
                                    'placeholder' => 'Work location',
                                    'required' => 'required',
                                    'disabled' => 'disabled'
                                ]) }}
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                    {{--<div class="col-6">
                        <div class="form-group mb-0">
                            <div class="controls">
                                {{ Form::label('edition', 'Edition') }}
                                {{ Form::text('edition', null, [
                                    'id' => 'edition',
                                    'class' => 'form-control',
                                    'placeholder' => 'Edition',
                                    'data-validation--message' => 'This field is ',
                                    'required'
                                ]) }}
                            </div>
                        </div>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
</fieldset>
<h6>Step 2</h6>
<fieldset>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <h6 class="mb-1">Specification</h6>
                <div class="skin skin-square form-group mt-1">
                    <div class="controls">
                        <div class="row">
                            @foreach($specificationOptions as $specification)
                                <div class="col-md-3 col-sm-12">
                                    <fieldset>
                                        {!! Form::checkbox('specification[]', $specification->code, isset($model)? in_array($specification->code, $model->specification): null, ['id' => $specification->code, 'class' => 'specification']) !!}
                                        {!! Form::label($specification->code, $specification->name) !!}
                                    </fieldset>
                                </div>
                            @endforeach
                        </div>
                        <div class="row" id="other_specification_section" style="display: {{isset($model) && $model->other_specification ? 'default' : 'none'}};">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <div class="controls">
                                        {{ Form::label('other_specification', 'If Other Specifications') }}
                                        {{ Form::text('other_specification', null, [
                                            'id' => 'other_specification',
                                            'class' => 'form-control',
                                            'placeholder' => 'Other Specification',
                                            'disabled' => isset($model) && $model->other_specification ? false : true
                                        ]) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br/>
                        <br/>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <div class="controls">
                                        {{ Form::label('edition', 'Edition') }}
                                        {{ Form::text('edition', null, [
                                            'id' => 'edition',
                                            'class' => 'form-control',
                                            'placeholder' => 'Edition',
                                            'data-validation--message' => 'This field is '
                                        ]) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <h6 class="mb-1">Inspection Method</h6>
                <div class="skin skin-square form-group mt-1">
                    <div class="controls">
                        <div class="row">
                            @foreach($inspectionMethods as $method)
                                <div class="col-md-3 col-sm-12">
                                    <fieldset>
                                        {!! Form::checkbox('inspection_method[]', $method, isset($model)? in_array($method, $model->inspection_method): null, ['id' => 'inspection_'.$method, 'class' => 'inspection_method']) !!}
                                        {!! Form::label($method, $method) !!}
                                    </fieldset>
                                </div>
                            @endforeach
                            <div class="col-md-3 col-sm-12">
                                <fieldset>
                                    <input type="checkbox" class="inspection_method" id="other_method" data-id="other" {{isset($model->other_inspection_method)? 'checked' : ''}}>
                                    <label for="other_method">Other</label>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row" id="other_inspection_method_section"
                             style="display: {{isset($model) && $model->other_inspection_method ? 'block' : 'none'}};">
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <div class="controls">
                                        {{ Form::label('other_inspection_method', 'If Other Inspection method') }}
                                        {{ Form::text('other_inspection_method', null, [
                                            'id' => 'other_inspection_method',
                                            'class' => 'form-control',
                                            'placeholder' => 'other Inspection method',
                                            'disabled' => isset($model->other_inspection_method) ? false : true
                                        ]) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <h6 class="mb-1">Equipments Used:</h6>
                <div class="card repeater">
                    @include('layouts.repeated.equipment_list_input', ['model' => isset($model)? $model : null , 'equipments' => $equipments])
                </div>
            </div>
        </div>
    </div>
</fieldset>
<h6>Step 3</h6>
<fieldset>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    {{--<div class="col-12 col-sm-6">
                        <div class="form-group">
                            <div class="controls">
                                {{ Form::label('inspection_description', 'Inspection Description:') }}
                                {{ Form::text('inspection_description', null, ['class' => 'form-control', 'placeholder' => 'Inspection Description', 'required']) }}
                            </div>
                        </div>
                    </div>--}}
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <div class="controls">
                                {{ Form::label('dc_description', 'D/C Description:') }}
                                {{ Form::text('dc_description', null, ['class' => 'form-control', 'placeholder' => 'D/C Description', 'required']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <div class="controls">
                                {{ Form::label('size', 'Size:') }}
                                {{ Form::text('size', null, ['class' => 'form-control', 'placeholder' => 'Size', 'required']) }}
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <div class="controls">
                                {{ Form::label('connection', 'Connection:') }}
                                {{ Form::text('connection', null, ['class' => 'form-control', 'placeholder' => 'Connection', 'required']) }}
                            </div>
                        </div>
                    </div>

										<div class="col-6 col-sm-6">
											<div class="form-group">
													<div class="controls">
															{{ Form::label('inspection_applied', 'Inspection Applied') }}
															{{ Form::text('inspection_applied', null, [
																	'id' => 'inspection_applied',
																	'class' => 'form-control',
																	'placeholder' => 'Inspection Applied',
																	'data-validation--message' => 'This field is '
															]) }}
													</div>
											</div>
									</div>
									<div class="col-6 col-sm-6">
											<div class="form-group">
													<div class="controls">
															{{ Form::label('internal_service_order', 'Internal Service Order') }}
															{{ Form::text('internal_service_order', null, [
																	'id' => 'internal_service_order',
																	'class' => 'form-control',
																	'placeholder' => 'Internal Service Order',
																	'data-validation--message' => 'This field is '
															]) }}
													</div>
											</div>
									</div>
                </div>
            </div>
        </div>
    </div>
</fieldset>
<h6>Step 4</h6>
<fieldset>
    <div class="card repeater">
        <div class="card-content collapse show">
            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <div class="controls">
                                {{ Form::label('standards_type', 'Pipe Type') }}
                                {{ Form::select('standards[type]', $pipeTypeOptions, null, ['class' => 'form-control', 'id' => 'standards_type', 'required']) }}
                                <div class="help-block"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <table style="width: 127%; margin-left:-12px; text-align: center; display: contents; font-size: 75%;">
                    <thead style="width: 100%;">
                    <tr>
                        <td  class=" bg-dark p-0 border-dark white" style="width: 5%;">
                            <table style="width: 100%; text-align: center;">
                                <tr>
                                    <td style="height: 62px;">Serial Number</td>
                                </tr>
                            </table>
                        </td>
                        <td class=" bg-dark p-0 border-dark white" style="width: 40%;">
                            <table style="width: 100%; text-align: center;">
                                <tr>Box Connection Dimension</tr>
                                <tr>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">
                                        Box<br/>Tong<br/>
                                        <hr/>
                                        {{ Form::text('standards[input_1]', '< 10', ['id' => 'standards_input_1', 'class' => 'standards_input', 'readonly']) }}

                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">D</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">DF</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">Seal Width</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">
                                        QC<br/>Max
                                        <hr/>
                                        {{ Form::text('standards[input_2]', '4 9/64', ['id' => 'standards_input_2', 'class' => 'standards_input', 'readonly']) }}

                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">
                                        CBL<br/>Min
                                        <hr/>
                                        {{ Form::text('standards[input_3]', '9/16', ['id' => 'standards_input_3', 'class' => 'standards_input', 'readonly']) }}
                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">Lbc</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">
                                        DCB
                                        <hr/>
                                        {{ Form::text('standards[input_4]', '<3 30/64', ['id' => 'standards_input_4', 'class' => 'standards_input', 'readonly']) }}
                                        <hr/>
                                        {{ Form::text('standards[input_5]', '>3 31/64', ['id' => 'standards_input_5', 'class' => 'standards_input', 'readonly']) }}

                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">BBCL</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 10%">Condition</td>
                                </tr>
                            </table>
                        </td>
                        <td class=" bg-dark p-0 border-dark white" style="width: 41%;">
                            <table style="width: 100%; text-align: center;">
                                <tr>Pin Connection Dimension</tr>
                                <tr>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">
                                        Pin<br/>Tong
                                        <hr/>
                                        {{ Form::text('standards[input_6]', '> 10', ['id' => 'standards_input_6', 'class' => 'standards_input', 'readonly']) }}
                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">D</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">d</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">DF</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">Seal<br>Width</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">
                                        Lpc<br/>Max
                                        <hr/>
                                        {{ Form::text('standards[input_7]', '4 1/16', ['id' => 'standards_input_7', 'class' => 'standards_input', 'readonly']) }}
                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">
                                        DRG
                                        <hr/>
                                        {{ Form::text('standards[input_8]', '<3 31/64', ['id' => 'standards_input_8', 'class' => 'standards_input', 'readonly']) }}
                                        <hr/>
                                        {{ Form::text('standards[input_9]', '<3 33/64', ['id' => 'standards_input_9', 'class' => 'standards_input', 'readonly']) }}

                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">
                                        SRGL
                                        <hr/>
                                        {{ Form::text('standards[input_10]', '< 23/32', ['id' => 'standards_input_10', 'class' => 'standards_input', 'readonly']) }}
                                        <hr/>
                                        {{ Form::text('standards[input_11]', '>1 1/32', ['id' => 'standards_input_11', 'class' => 'standards_input', 'readonly']) }}

                                    </td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">Slip Recess</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">Elevator Recess</td>
                                    <td class=" bg-dark p-0 border-dark white" style="width: 9%;">Condition</td>
                                </tr>
                            </table>
                        </td>
                        <td  class=" bg-dark p-0 border-dark white" style="width: 4%;">
                            <table style="width: 100%; text-align: center;">
                                <tr>
                                    <td style="height: 62px;">Overall Length</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    </thead>

                    <tbody data-repeater-list="inspection_data">
                    @foreach(isset($model) && is_array($model->inspection_data) && count($model->inspection_data )  ? $model->inspection_data : $inspection_data_template as $item)
                        <tr data-repeater-item>
                            <td class="p-0 white">
                                <table style="width: 100%; text-align: center;">
                                    <tr style="height: 22px;">
                                        <td class=" p-0 border-dark white">
                                            <input type="text" id="{{'input_1'}}" name="{{'input_1'}}"  value="{{$item['input_1']}}" class="cell-input" placeholder="..." />
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td>
                                <table style="width: 100%; text-align: center;">
                                    <tr style="height: 22px;">
                                        <td class="p-0 border-dark white" style="width: 10%;">
                                            <input type="text" id="{{'input_2'}}" name="{{'input_2'}}"  value="{{$item['input_2']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_3'}}" name="{{'input_3'}}"  value="{{$item['input_3']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_4'}}" name="{{'input_4'}}"  value="{{$item['input_4']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_5'}}" name="{{'input_5'}}"  value="{{$item['input_5']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_6'}}" name="{{'input_6'}}"  value="{{$item['input_6']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_7'}}" name="{{'input_7'}}"  value="{{$item['input_7']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_8'}}" name="{{'input_8'}}"  value="{{$item['input_8']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_9'}}" name="{{'input_9'}}" value="{{$item['input_9']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_10'}}" name="{{'input_10'}}" value="{{$item['input_10']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="width: 10%">
                                            <input type="text" id="{{'input_11'}}" name="{{'input_11'}}" value="{{$item['input_11']}}" class="cell-input" placeholder="..." />
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td>
                                <table style="width: 100%; text-align: center;">
                                    <tr style="height: 22px;">
                                        <td class="p-0 border-dark white">
                                            <input type="text" id="{{'input_12'}}" name="{{'input_12'}}" value="{{$item['input_12']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white">
                                            <input type="text" id="{{'input_13'}}" name="{{'input_13'}}" value="{{$item['input_13']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_14'}}" name="{{'input_14'}}" value="{{$item['input_14']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_15'}}" name="{{'input_15'}}" value="{{$item['input_15']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_16'}}" name="{{'input_16'}}" value="{{$item['input_16']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_17'}}" name="{{'input_17'}}" value="{{$item['input_17']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_18'}}" name="{{'input_18'}}" value="{{$item['input_18']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_19'}}" name="{{'input_19'}}" value="{{$item['input_19']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_20'}}" name="{{'input_20'}}" value="{{$item['input_20']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_21'}}" name="{{'input_21'}}" value="{{$item['input_21']}}" class="cell-input" placeholder="..." />
                                        </td>
                                        <td class="p-0 border-dark white" style="">
                                            <input type="text" id="{{'input_22'}}" name="{{'input_22'}}" value="{{$item['input_22']}}" class="cell-input" placeholder="..." />
                                        </td>
                                    </tr>
                                </table>

                            </td>
                            <td>
                                <table style="width: 100%; text-align: center;">
                                    <tr style="height: 22px;">
                                        <td class=" p-0 border-dark white">
                                            <input type="text" id="{{'input_23'}}" name="{{'input_23'}}"  value="{{isset($item['input_23']) ? $item['input_23'] : '' }}" class="cell-input" placeholder="..." />
                                        </td>
                                    </tr>
                                </table>

                            </td>
                            <td>
                                <div class=" col-1">
                                    <button type="button" class="btn btn-danger" data-repeater-delete><i
                                                class="ft-x"></i></button>
                                </div>

                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
            <div class=" form-group overflow-hidden">
                <div class="col-12">
                    <button type="button" data-repeater-create class="btn btn-primary"><i
                                class="ft-plus"></i> Add
                    </button>
                </div>
            </div>
        </div>
    </div>
</fieldset>

<h6>Step 5</h6>
<fieldset>
    <div class="card">
        <div class="card-content collapse show">
            <div class="card-body">
                <h4>Results</h4>
                <div class="card">
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('connection_defective', 'Connection Defective (Red):') }}
                                            {{ Form::text('connection_defective', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('connection_accepted', 'Connection Accepted (White):') }}
                                            {{ Form::text('connection_accepted', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('connection_to_be_repaired', 'Connection To Be Repaired:') }}
                                            {{ Form::text('connection_to_be_repaired', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('total_connection_inspected', 'Total Connection Inspected:') }}
                                            {{ Form::text('total_connection_inspected', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('joints_to_be_repaired', 'Joints To Be Repaired:') }}
                                            {{ Form::text('joints_to_be_repaired', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('total_joints_inspected', 'Total Jonts Inspected:') }}
                                            {{ Form::text('total_joints_inspected', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => '', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <h4>Final Conclusion</h4>
                <div class="card">
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <div class="controls">
                                            {{ Form::label('comment', 'Comment') }}
                                            {{ Form::textarea('comment', null, ['class' => 'form-control', 'rows' => 2, 'required' => '', 'placeholder' => 'Conclusion...', 'aria-invalid' => 'false', 'data-validation-required-message' => 'This field is required']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</fieldset>

<script src="{{asset('app-assets/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
<script src="{{asset('app-assets/js/scripts/forms/form-repeater.js')}}"></script>
<script>

  $(document).ready(function() {
    var pipeTypeStandards = @json($pipeTypeStandards);

    function updateInputs() {
      var selectedType = $('#standards_type').val();

      if (selectedType in pipeTypeStandards) {
        var standards = pipeTypeStandards[selectedType];

        for (var i = 1; i <= 11; i++) {
          var inputName = 'standards[input_' + i + ']';
          if (standards['input_' + i]) {
            $('input[name="' + inputName + '"]').val(standards['input_' + i]);
          } else {
            $('input[name="' + inputName + '"]').val('');
          }
        }
      }
    }

    updateInputs();

    $('#standards_type').change(function() {
      updateInputs();
    });
  });
  $('.repeater').each(function () {
    var $repeater = $(this);
    if ($repeater.data('inspectionTubularRepeaterBound')) {
      return;
    }

    $repeater.data('inspectionTubularRepeaterBound', true);
    $repeater.repeater({
      show: function () {
        $(this).slideDown();
      },
      hide: function (remove) {
        var $item = $(this);

        if (window.Swal && typeof window.Swal.fire === 'function') {
          window.Swal.fire({
            title: 'Delete row?',
            text: 'This row will be removed from the report.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#f44336'
          }).then(function (result) {
            if (result.isConfirmed) {
              $item.slideUp(150, function () {
                remove.call(this);
              });
            }
          });
          return;
        }

        if (confirm('Delete this row?')) {
          $item.slideUp(150, function () {
            remove.call(this);
          });
        }
      }
    });
  });
</script>


@extends("layouts.principal")

@section('content')
    <div class="row g-6">
        <!-- Select2 -->
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Select2</h5>
                <div class="card-body">
                    <div class="row g-6">
                        <!-- Basic -->
                        <div class="col-md-6">
                            <label for="select2Basic" class="form-label">Basic</label>
                            <select id="select2Basic" class="select2 form-select" data-allow-clear="true">
                                <option value="AK">Alaska</option>
                                <option value="HI">Hawaii</option>
                                <option value="CA">California</option>
                                <option value="NV">Nevada</option>
                                <option value="OR">Oregon</option>
                                <option value="WA">Washington</option>
                                <option value="AZ">Arizona</option>
                                <option value="CO">Colorado</option>
                                <option value="ID">Idaho</option>
                                <option value="MT">Montana</option>
                                <option value="NE">Nebraska</option>
                                <option value="NM">New Mexico</option>
                                <option value="ND">North Dakota</option>
                                <option value="UT">Utah</option>
                                <option value="WY">Wyoming</option>
                                <option value="AL">Alabama</option>
                                <option value="AR">Arkansas</option>
                                <option value="IL">Illinois</option>
                                <option value="IA">Iowa</option>
                                <option value="KS">Kansas</option>
                                <option value="KY">Kentucky</option>
                                <option value="LA">Louisiana</option>
                                <option value="MN">Minnesota</option>
                                <option value="MS">Mississippi</option>
                                <option value="MO">Missouri</option>
                                <option value="OK">Oklahoma</option>
                                <option value="SD">South Dakota</option>
                                <option value="TX">Texas</option>
                                <option value="TN">Tennessee</option>
                                <option value="WI">Wisconsin</option>
                                <option value="CT">Connecticut</option>
                                <option value="DE">Delaware</option>
                                <option value="FL">Florida</option>
                                <option value="GA">Georgia</option>
                                <option value="IN">Indiana</option>
                                <option value="ME">Maine</option>
                                <option value="MD">Maryland</option>
                                <option value="MA">Massachusetts</option>
                                <option value="MI">Michigan</option>
                                <option value="NH">New Hampshire</option>
                                <option value="NJ">New Jersey</option>
                                <option value="NY">New York</option>
                                <option value="NC">North Carolina</option>
                                <option value="OH">Ohio</option>
                                <option value="PA">Pennsylvania</option>
                                <option value="RI">Rhode Island</option>
                                <option value="SC">South Carolina</option>
                                <option value="VT">Vermont</option>
                                <option value="VA">Virginia</option>
                                <option value="WV">West Virginia</option>
                            </select>
                        </div>
                        <!-- Multiple -->
                        <div class="col-md-6">
                            <label for="select2Multiple" class="form-label">Multiple</label>
                            <select id="select2Multiple" class="select2 form-select" multiple>
                                <optgroup label="Alaskan/Hawaiian Time Zone">
                                    <option value="AK">Alaska</option>
                                    <option value="HI">Hawaii</option>
                                </optgroup>
                                <optgroup label="Pacific Time Zone">
                                    <option value="CA">California</option>
                                    <option value="NV">Nevada</option>
                                    <option value="OR">Oregon</option>
                                    <option value="WA">Washington</option>
                                </optgroup>
                                <optgroup label="Mountain Time Zone">
                                    <option value="AZ">Arizona</option>
                                    <option value="CO" selected>Colorado</option>
                                    <option value="ID">Idaho</option>
                                    <option value="MT">Montana</option>
                                    <option value="NE">Nebraska</option>
                                    <option value="NM">New Mexico</option>
                                    <option value="ND">North Dakota</option>
                                    <option value="UT">Utah</option>
                                    <option value="WY">Wyoming</option>
                                </optgroup>
                                <optgroup label="Central Time Zone">
                                    <option value="AL">Alabama</option>
                                    <option value="AR">Arkansas</option>
                                    <option value="IL">Illinois</option>
                                    <option value="IA">Iowa</option>
                                    <option value="KS">Kansas</option>
                                    <option value="KY">Kentucky</option>
                                    <option value="LA">Louisiana</option>
                                    <option value="MN">Minnesota</option>
                                    <option value="MS">Mississippi</option>
                                    <option value="MO">Missouri</option>
                                    <option value="OK">Oklahoma</option>
                                    <option value="SD">South Dakota</option>
                                    <option value="TX">Texas</option>
                                    <option value="TN">Tennessee</option>
                                    <option value="WI">Wisconsin</option>
                                </optgroup>
                                <optgroup label="Eastern Time Zone">
                                    <option value="CT">Connecticut</option>
                                    <option value="DE">Delaware</option>
                                    <option value="FL" selected>Florida</option>
                                    <option value="GA">Georgia</option>
                                    <option value="IN">Indiana</option>
                                    <option value="ME">Maine</option>
                                    <option value="MD">Maryland</option>
                                    <option value="MA">Massachusetts</option>
                                    <option value="MI">Michigan</option>
                                    <option value="NH">New Hampshire</option>
                                    <option value="NJ">New Jersey</option>
                                    <option value="NY">New York</option>
                                    <option value="NC">North Carolina</option>
                                    <option value="OH">Ohio</option>
                                    <option value="PA">Pennsylvania</option>
                                    <option value="RI">Rhode Island</option>
                                    <option value="SC">South Carolina</option>
                                    <option value="VT">Vermont</option>
                                    <option value="VA">Virginia</option>
                                    <option value="WV">West Virginia</option>
                                </optgroup>
                            </select>
                        </div>
                        <!-- Disabled -->
                        <div class="col-md-6">
                            <label for="select2Disabled" class="form-label">Disabled</label>
                            <select id="select2Disabled" class="select2 form-select" disabled>
                                <option value="1">Option1</option>
                                <option value="2" selected>Option2</option>
                                <option value="3">Option3</option>
                                <option value="4">Option4</option>
                            </select>
                        </div>
                        <!-- Icons -->
                        <div class="col-md-6">
                            <label for="select2Icons" class="form-label">Icons</label>
                            <select id="select2Icons" class="select2-icons form-select">
                                <optgroup label="Services">
                                    <option value="Bootstrap5" data-icon="icon-base ti tabler-brand-bootstrap" selected>
                                        Bootstrap 5
                                    </option>
                                    <option value="codepen" data-icon="icon-base ti tabler-brand-codepen">Codepen
                                    </option>
                                    <option value="php" data-icon="icon-base ti tabler-brand-php">
                                        PHP</option>
                                    <option value="pinterest2" data-icon="icon-base ti tabler-brand-css3">CSS3</option>
                                    <option value="html5" data-icon="icon-base ti tabler-brand-html5">HTML5</option>
                                </optgroup>
                                <optgroup label="File types">
                                    <option value="pdf" data-icon="icon-base ti tabler-file-description">PDF
                                    </option>
                                    <option value="word" data-icon="icon-base ti tabler-file-description">Word
                                    </option>
                                    <option value="js" data-icon="icon-base ti tabler-brand-javascript">JavaScript
                                    </option>
                                    <option value="facebook" data-icon="icon-base ti tabler-brand-facebook">Facebook
                                    </option>
                                </optgroup>
                                <optgroup label="Browsers">
                                    <option value="chrome" data-icon="icon-base ti tabler-brand-chrome">Chrome</option>
                                    <option value="firefox" data-icon="icon-base ti tabler-brand-firefox">Firefox
                                    </option>
                                    <option value="safari" data-icon="icon-base ti tabler-brand-edge">Edge</option>
                                    <option value="opera" data-icon="icon-base ti tabler-brand-opera">Opera</option>
                                    <option value="Ubuntu" data-icon="icon-base ti tabler-brand-ubuntu">Ubuntu</option>
                                </optgroup>
                            </select>
                        </div>
                        <!-- Colors -->
                        <!-- Primary -->
                        <div class="col-md-6">
                            <label for="select2Primary" class="form-label">Primary</label>
                            <div class="select2-primary">
                                <select id="select2Primary" class="select2 form-select" multiple>
                                    <option value="1" selected>Option1</option>
                                    <option value="2" selected>Option2</option>
                                    <option value="3">Option3</option>
                                    <option value="4">Option4</option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- /Select2 -->
    </div>
@endsection
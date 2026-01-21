<template>
    <main class="main-page" id="">
        <template v-if="pageReady">
            <template v-if="showHeader">
                <section class="page-section q-pa-md" >
                    <div class="container">
                        <div class="row justify-between items-center q-col-gutter-md">
                            <div  v-if="!isSubPage"  class="col-auto " >
                                <q-btn @click="$router.go(-1)"     outline  flat :rounded="false"  size=""  color="primary"  no-caps  unelevated   class="" >
                                    <q-icon name="arrow_back"></q-icon>                             
                                </q-btn>
                            </div>
                            <div  class="col " >
                                <div class=" text-h6 text-primary" >
                                    Edit Personaldetail
                                </div>
                            </div>
                            <!--topcardactiontemplates-->
                        </div>
                    </div>
                </section>
            </template>
            <section class="page-section " >
                <div class="container">
                    <div class="row q-col-gutter-x-md">
                        <div  class="col-md-9 col-12 comp-grid" >
                            <div >
                                <q-card bordered  :flat="isSubPage" class="q-pa-md nice-shadow-6">
                                    <q-form ref="observer"  @submit.prevent="submitForm()">
                                    <!--[form-content-start]-->
                                    <div class="row q-col-gutter-x-md">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlname" v-model.trim="formData.name"  label="Name" type="text" placeholder="Enter Name"      
                                                    class="" :error="isFieldValid('name')" :error-message="getFieldError('name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Age 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlage" v-model.trim="formData.age"  label="Age" type="number" placeholder="Enter Age"   step="any"    
                                                    class="" :error="isFieldValid('age')" :error-message="getFieldError('age')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Date Of Birth 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrldate_of_birth" v-model="formData.date_of_birth" label="Date Of Birth"    :error="isFieldValid('date_of_birth')" :error-message="getFieldError('date_of_birth')">
                                                    <template v-slot:append>
                                                        <q-icon name="date_range" class="cursor-pointer">
                                                        <q-popup-proxy ref="ctrldate_of_birth" transition-show="scale" transition-hide="scale">
                                                        <q-date    mask="YYYY-MM-DD" v-model="formData.date_of_birth" @input="$refs.ctrldate_of_birth.hide()" />
                                                        </q-popup-proxy>
                                                        </q-icon>
                                                    </template>
                                                    </q-input>      
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    School Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlschool_name" v-model.trim="formData.school_name"  label="School Name" type="text" placeholder="Enter School Name"      
                                                    class="" :error="isFieldValid('school_name')" :error-message="getFieldError('school_name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Fathers Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlfathers_name" v-model.trim="formData.fathers_name"  label="Fathers Name" type="text" placeholder="Enter Fathers Name"      
                                                    class="" :error="isFieldValid('fathers_name')" :error-message="getFieldError('fathers_name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Fathers Occuption 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlfathers_occuption" v-model.trim="formData.fathers_occuption"  label="Fathers Occuption" type="text" placeholder="Enter Fathers Occuption"      
                                                    class="" :error="isFieldValid('fathers_occuption')" :error-message="getFieldError('fathers_occuption')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Mothers Name 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlmothers_name" v-model.trim="formData.mothers_name"  label="Mothers Name" type="text" placeholder="Enter Mothers Name"      
                                                    class="" :error="isFieldValid('mothers_name')" :error-message="getFieldError('mothers_name')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Mothers Occupation 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlmothers_occupation" v-model.trim="formData.mothers_occupation"  label="Mothers Occupation" type="text" placeholder="Enter Mothers Occupation"      
                                                    class="" :error="isFieldValid('mothers_occupation')" :error-message="getFieldError('mothers_occupation')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Address 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input  ref="ctrladdress" rows="5"  v-model="formData.address" placeholder="Enter Address"    type="textarea" :error="isFieldValid('address')" :error-message="getFieldError('address')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    City 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcity" v-model.trim="formData.city"  label="City" type="text" placeholder="Enter City"      
                                                    class="" :error="isFieldValid('city')" :error-message="getFieldError('city')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    State 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlstate" v-model.trim="formData.state"  label="State" type="text" placeholder="Enter State"      
                                                    class="" :error="isFieldValid('state')" :error-message="getFieldError('state')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Country 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcountry" v-model.trim="formData.country"  label="Country" type="text" placeholder="Enter Country"      
                                                    class="" :error="isFieldValid('country')" :error-message="getFieldError('country')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Pincode 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlpincode" v-model.trim="formData.pincode"  label="Pincode" type="text" placeholder="Enter Pincode"      
                                                    class="" :error="isFieldValid('pincode')" :error-message="getFieldError('pincode')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Blood Group 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlblood_group" v-model.trim="formData.blood_group"  label="Blood Group" type="text" placeholder="Enter Blood Group"      
                                                    class="" :error="isFieldValid('blood_group')" :error-message="getFieldError('blood_group')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Disability 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrldisability" v-model.trim="formData.disability"  label="Disability" type="text" placeholder="Enter Disability"      
                                                    class="" :error="isFieldValid('disability')" :error-message="getFieldError('disability')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Nationality 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlnationality" v-model.trim="formData.nationality"  label="Nationality" type="text" placeholder="Enter Nationality"      
                                                    class="" :error="isFieldValid('nationality')" :error-message="getFieldError('nationality')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--[form-content-end]-->
                                    <div v-if="showSubmitButton" class="text-center q-my-md">
                                        <q-btn  outline   :rounded="false"  color="primary"  no-caps  unelevated   type="submit" icon-right="send" :loading="saving">
                                            {{ submitButtonLabel }}
                                            <template v-slot:loading>
                                                <q-spinner-oval />
                                            </template>
                                        </q-btn>
                                    </div>
                                    </q-form>
                                    <slot :submit="submitForm" :saving="saving"></slot>
                                </q-card>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </template>
        <template v-if="loading">
            <div style="min-height:200px" class="q-pa-sm text-center relative-position">
                <q-inner-loading color="primary" label="Loading..." showing></q-inner-loading>
            </div>
        </template>
    </main>
</template>
<script setup>
	import {  computed, ref, reactive, toRefs, onMounted } from 'vue';
	import { required, numeric, } from 'src/services/validators';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useEditPage } from 'src/composables/editpage';
	import { usePageStore } from 'src/stores/page';
	
	const props = defineProps({
		id: [String, Number],
		pageName: {
			type: String,
			default: 'personaldetails',
		},
		pageStoreKey: {
			type: String,
			default: 'PERSONALDETAILS',
		},
		routeName: {
			type: String,
			default: 'personaldetailsedit',
		},
		pagePath: {
			type : String,
			default : 'personaldetails/edit',
		},
		apiPath: {
			type: String,
			default: 'personaldetails/edit',
		},
		submitButtonLabel: {
			type: String,
			default: "Update",
		},
		msgTitle: {
			type: String,
			default: "Update Record",
		},
		msgBeforeSave: {
			type: String,
			default: "",
		},
		msgAfterSave: {
			type: String,
			default: "Record updated successfully",
		},
		formValidationError: {
			type: String,
			default: "Form is invalid",
		},
		formValidationMsg: {
			type: String,
			default: "Please complete the form",
		},
		showHeader: {
			type: Boolean,
			default: true,
		},
		showSubmitButton: {
			type: Boolean,
			default: true,
		},
		redirect: {
			type : Boolean,
			default : true,
		},
		isSubPage: {
			type : Boolean,
			default : false,
		},
	});
	
	const store = usePageStore(props.pageStoreKey);
	const app = useApp();
	
	const formDefaultValues = Object.assign({
		name: "NULL", age: "NULL", date_of_birth: "NULL", school_name: "NULL", fathers_name: "NULL", fathers_occuption: "NULL", mothers_name: "NULL", mothers_occupation: "NULL", address: "", city: "NULL", state: "NULL", country: "NULL", pincode: "NULL", blood_group: "NULL", disability: "NULL", nationality: "NULL", 
	}, props.pageData);
	
	const formData = reactive({ ...formDefaultValues });
	
	//event raised after form submit
	function afterSubmit(response) {
		app.flashMsg(props.msgTitle, props.msgAfterSave);
		if(app.isDialogOpen()){
			app.closeDialogs(); // if page is open as dialog, close dialog
		}
		else if(props.redirect){
			app.navigateTo(`/personaldetails`);
		}
	}
	
	//vuelidate form validation rules
	const rules = computed(() => {
		return {
			age: { numeric }
		}
	});
	
	const page = useEditPage({ store, props, formData, rules, afterSubmit });
	
	const {  saving, loading, pageReady,   } = toRefs(page.state);
	
	const {  currentRecord: editRecord } = toRefs(store.state);
	
	const { load, submitForm, isFieldValid, getFieldError,  } = page.methods;
	
	useMeta(() => {
		return {
			//set browser title
			title: "Edit Personaldetail"
		}
	});
	
	onMounted(()=>{ 
	});
</script>
<style scoped>
</style>

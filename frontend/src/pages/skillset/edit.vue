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
                                    Edit Skillset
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
                                                    Problem Solving 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlproblem_solving" v-model.trim="formData.problem_solving"  label="Problem Solving" type="text" placeholder="Enter Problem Solving"      
                                                    class="" :error="isFieldValid('problem_solving')" :error-message="getFieldError('problem_solving')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Clubs Activity 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlclubs_activity" v-model.trim="formData.clubs_activity"  label="Clubs Activity" type="text" placeholder="Enter Clubs Activity"      
                                                    class="" :error="isFieldValid('clubs_activity')" :error-message="getFieldError('clubs_activity')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Achievements 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlachievements" v-model.trim="formData.achievements"  label="Achievements" type="text" placeholder="Enter Achievements"      
                                                    class="" :error="isFieldValid('achievements')" :error-message="getFieldError('achievements')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Interests 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlinterests" v-model.trim="formData.interests"  label="Interests" type="text" placeholder="Enter Interests"      
                                                    class="" :error="isFieldValid('interests')" :error-message="getFieldError('interests')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Hobbies 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlhobbies" v-model.trim="formData.hobbies"  label="Hobbies" type="text" placeholder="Enter Hobbies"      
                                                    class="" :error="isFieldValid('hobbies')" :error-message="getFieldError('hobbies')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Competions Attended 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcompetions_attended" v-model.trim="formData.competions_attended"  label="Competions Attended" type="text" placeholder="Enter Competions Attended"      
                                                    class="" :error="isFieldValid('competions_attended')" :error-message="getFieldError('competions_attended')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Certificates Recieved 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrlcertificates_recieved" v-model.trim="formData.certificates_recieved"  label="Certificates Recieved" type="text" placeholder="Enter Certificates Recieved"      
                                                    class="" :error="isFieldValid('certificates_recieved')" :error-message="getFieldError('certificates_recieved')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Talent Area 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrltalent_area" v-model.trim="formData.talent_area"  label="Talent Area" type="text" placeholder="Enter Talent Area"      
                                                    class="" :error="isFieldValid('talent_area')" :error-message="getFieldError('talent_area')">
                                                    </q-input>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-sm-3 col-12">
                                                    Domain Of Interest 
                                                </div>
                                                <div class="col-sm-9 col-12">
                                                    <q-input   ref="ctrldomain_of_interest" v-model.trim="formData.domain_of_interest"  label="Domain Of Interest" type="text" placeholder="Enter Domain Of Interest"      
                                                    class="" :error="isFieldValid('domain_of_interest')" :error-message="getFieldError('domain_of_interest')">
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
	import { required, } from 'src/services/validators';
	import { useMeta } from 'quasar';
	import { useApp } from 'src/composables/app';
	import { useEditPage } from 'src/composables/editpage';
	import { usePageStore } from 'src/stores/page';
	
	const props = defineProps({
		id: [String, Number],
		pageName: {
			type: String,
			default: 'skillset',
		},
		pageStoreKey: {
			type: String,
			default: 'SKILLSET',
		},
		routeName: {
			type: String,
			default: 'skillsetedit',
		},
		pagePath: {
			type : String,
			default : 'skillset/edit',
		},
		apiPath: {
			type: String,
			default: 'skillset/edit',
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
		problem_solving: "NULL", clubs_activity: "NULL", achievements: "NULL", interests: "NULL", hobbies: "NULL", competions_attended: "NULL", certificates_recieved: "NULL", talent_area: "NULL", domain_of_interest: "NULL", 
	}, props.pageData);
	
	const formData = reactive({ ...formDefaultValues });
	
	//event raised after form submit
	function afterSubmit(response) {
		app.flashMsg(props.msgTitle, props.msgAfterSave);
		if(app.isDialogOpen()){
			app.closeDialogs(); // if page is open as dialog, close dialog
		}
		else if(props.redirect){
			app.navigateTo(`/skillset`);
		}
	}
	
	//vuelidate form validation rules
	const rules = computed(() => {
		return {
		}
	});
	
	const page = useEditPage({ store, props, formData, rules, afterSubmit });
	
	const {  saving, loading, pageReady,   } = toRefs(page.state);
	
	const {  currentRecord: editRecord } = toRefs(store.state);
	
	const { load, submitForm, isFieldValid, getFieldError,  } = page.methods;
	
	useMeta(() => {
		return {
			//set browser title
			title: "Edit Skillset"
		}
	});
	
	onMounted(()=>{ 
	});
</script>
<style scoped>
</style>

<template>
    <div id="master-detailpage">
        <q-tabs  inline-label v-model="selectedTab" active-color="primary" indicator-color="primary" align="left">
            <template v-if="auth.canView('arrear')">
                <q-tab no-caps name="arrear" icon="extension" label="Student Arrear" />
            </template>
            <template v-if="auth.canView('attendance')">
                <q-tab no-caps name="attendance" icon="extension" label="Student Attendance" />
            </template>
            <template v-if="auth.canView('certificate')">
                <q-tab no-caps name="certificate" icon="extension" label="Student Certificate" />
            </template>
            <template v-if="auth.canView('facultyallocation')">
                <q-tab no-caps name="facultyallocation" icon="extension" label="Student Facultyallocation" />
            </template>
            <template v-if="auth.canView('hostel')">
                <q-tab no-caps name="hostel" icon="extension" label="Student Hostel" />
            </template>
            <template v-if="auth.canView('marks')">
                <q-tab no-caps name="marks" icon="extension" label="Student Marks" />
            </template>
            <template v-if="auth.canView('parents')">
                <q-tab no-caps name="parents" icon="extension" label="Student Parents" />
            </template>
            <template v-if="auth.canView('remarks')">
                <q-tab no-caps name="remarks" icon="extension" label="Student Remarks" />
            </template>
        </q-tabs>
        <q-separator></q-separator>
        <q-tab-panels keep-alive v-model="selectedTab" animated>
            <template v-if="auth.canView('arrear')">
                <q-tab-panel class="q-pa-none" name="arrear">
                    <div class="reset-grid">
                        <list-arrear-page ref="arrearListPage"  field-name="arrear.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                            </list-arrear-page>
                        </div>
                    </q-tab-panel>
                </template>
                <template v-if="auth.canView('attendance')">
                    <q-tab-panel class="q-pa-none" name="attendance">
                        <div class="reset-grid">
                            <list-attendance-page ref="attendanceListPage"  field-name="attendance.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                </list-attendance-page>
                            </div>
                        </q-tab-panel>
                    </template>
                    <template v-if="auth.canView('certificate')">
                        <q-tab-panel class="q-pa-none" name="certificate">
                            <div class="reset-grid">
                                <list-certificate-page ref="certificateListPage"  field-name="certificate.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                    </list-certificate-page>
                                </div>
                            </q-tab-panel>
                        </template>
                        <template v-if="auth.canView('facultyallocation')">
                            <q-tab-panel class="q-pa-none" name="facultyallocation">
                                <div class="reset-grid">
                                    <list-facultyallocation-page ref="facultyallocationListPage"  field-name="facultyallocation.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                        </list-facultyallocation-page>
                                    </div>
                                </q-tab-panel>
                            </template>
                            <template v-if="auth.canView('hostel')">
                                <q-tab-panel class="q-pa-none" name="hostel">
                                    <div class="reset-grid">
                                        <list-hostel-page ref="hostelListPage"  field-name="hostel.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                            </list-hostel-page>
                                        </div>
                                    </q-tab-panel>
                                </template>
                                <template v-if="auth.canView('marks')">
                                    <q-tab-panel class="q-pa-none" name="marks">
                                        <div class="reset-grid">
                                            <list-marks-page ref="marksListPage"  field-name="marks.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                                </list-marks-page>
                                            </div>
                                        </q-tab-panel>
                                    </template>
                                    <template v-if="auth.canView('parents')">
                                        <q-tab-panel class="q-pa-none" name="parents">
                                            <div class="reset-grid">
                                                <list-parents-page ref="parentsListPage"  field-name="parents.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                                    </list-parents-page>
                                                </div>
                                            </q-tab-panel>
                                        </template>
                                        <template v-if="auth.canView('remarks')">
                                            <q-tab-panel class="q-pa-none" name="remarks">
                                                <div class="reset-grid">
                                                    <list-remarks-page ref="remarksListPage"  field-name="remarks.id" :field-value="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                                                        </list-remarks-page>
                                                    </div>
                                                </q-tab-panel>
                                            </template>
                                        </q-tab-panels>
                                    </div>
</template>
<script setup>
import { watch, computed, ref, onMounted } from 'vue';
import { usePageStore } from 'src/stores/page';
import { useApp } from 'src/composables/app.js';
import { useAuth } from 'src/composables/auth';
import listArrearPage from "../arrear/list.vue";
import listAttendancePage from "../attendance/list.vue";
import listCertificatePage from "../certificate/list.vue";
import listFacultyallocationPage from "../facultyallocation/list.vue";
import listHostelPage from "../hostel/list.vue";
import listMarksPage from "../marks/list.vue";
import listParentsPage from "../parents/list.vue";
import listRemarksPage from "../remarks/list.vue";
const props = defineProps({
	isSubPage: {
		type : Boolean,
		default : true,
	},
	scrollIntoView: {
		type : Boolean,
		default : false,
	},
});
const app = useApp();
const auth = useAuth();
const store = usePageStore('STUDENTS');
const masterRecord = computed(() => store.state.currentRecord);
const pageReady = computed(() => masterRecord.value != null);
const selectedTab = ref("arrear");
function scrollToDetailPage() {
	if (props.scrollIntoView) {
		const pageElement = document.getElementById('master-detailpage');
		if(pageElement){
			pageElement.scrollIntoView({behavior:'smooth', block:'start'});
		}
	}
}
// pass form data from master to detail
function setDetailPageFormData(){
	const record = masterRecord.value;
	 
	// set arrear form data
	const arrearStore = usePageStore('arrear');
	arrearStore.setFormData({  });
	 
	// set attendance form data
	const attendanceStore = usePageStore('attendance');
	attendanceStore.setFormData({  });
	 
	// set certificate form data
	const certificateStore = usePageStore('certificate');
	certificateStore.setFormData({  });
	 
	// set facultyallocation form data
	const facultyallocationStore = usePageStore('facultyallocation');
	facultyallocationStore.setFormData({  });
	 
	// set hostel form data
	const hostelStore = usePageStore('hostel');
	hostelStore.setFormData({  });
	 
	// set marks form data
	const marksStore = usePageStore('marks');
	marksStore.setFormData({  });
	 
	// set parents form data
	const parentsStore = usePageStore('parents');
	parentsStore.setFormData({  });
	 
	// set remarks form data
	const remarksStore = usePageStore('remarks');
	remarksStore.setFormData({  });
}
watch(() => masterRecord, (current) => {
		setDetailPageFormData();
		scrollToDetailPage();
	},
	{ deep: true, immediate: true }
);
onMounted(()=>{
    scrollToDetailPage();
});
</script>

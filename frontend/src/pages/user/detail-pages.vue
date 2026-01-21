<template>
    <div id="master-detailpage">
        <q-tabs  inline-label v-model="selectedTab" active-color="primary" indicator-color="primary" align="left">
            <template v-if="auth.canView('students/view')">
                <q-tab no-caps name="students" icon="extension" label="User Students" />
            </template>
            <template v-if="auth.canView('mentor/view')">
                <q-tab no-caps name="mentor" icon="extension" label="User Mentor" />
            </template>
            <template v-if="auth.canView('parents/view')">
                <q-tab no-caps name="parents" icon="extension" label="User Parents" />
            </template>
        </q-tabs>
        <q-separator></q-separator>
        <q-tab-panels keep-alive v-model="selectedTab" animated>
            <template v-if="auth.canView('students/view')">
                <q-tab-panel class="q-pa-none" name="students">
                    <div class="reset-grid">
                        <view-students-page ref="studentsViewPage"  :id="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                        </view-students-page>
                    </div>
                </q-tab-panel>
            </template>
            <template v-if="auth.canView('mentor/view')">
                <q-tab-panel class="q-pa-none" name="mentor">
                    <div class="reset-grid">
                        <view-mentor-page ref="mentorViewPage"  :id="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                        </view-mentor-page>
                    </div>
                </q-tab-panel>
            </template>
            <template v-if="auth.canView('parents/view')">
                <q-tab-panel class="q-pa-none" name="parents">
                    <div class="reset-grid">
                        <view-parents-page ref="parentsViewPage"  :id="masterRecord.id" :show-header="false" :show-breadcrumbs="false" isSubPage>
                        </view-parents-page>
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
import viewStudentsPage from "../students/view.vue";
import viewMentorPage from "../mentor/view.vue";
import viewParentsPage from "../parents/view.vue";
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
const store = usePageStore('USER');
const masterRecord = computed(() => store.state.currentRecord);
const pageReady = computed(() => masterRecord.value != null);
const selectedTab = ref("students");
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
	 
	// set students form data
	const studentsStore = usePageStore('students');
	studentsStore.setFormData({  });
	 
	// set mentor form data
	const mentorStore = usePageStore('mentor');
	mentorStore.setFormData({  });
	 
	// set parents form data
	const parentsStore = usePageStore('parents');
	parentsStore.setFormData({  });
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

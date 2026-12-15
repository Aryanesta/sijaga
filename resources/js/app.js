
import Alpine from 'alpinejs';
import { ansafeEducationGallery } from './ansafe/education-gallery';
import { ansafeLiveDatetime } from './ansafe/live-datetime';
import { ansafePatientTable } from './ansafe/patient-table';
import { ansafeEducationFormGuard } from './ansafe/unsaved-guard';
import { ansafeEducationVideoActions } from './ansafe/education-video-actions';
import { ansafeFamilyMonitoringChecklist } from './ansafe/family-monitoring-checklist';
import { ansafeFamilyMonitoringContentAdmin } from './ansafe/family-monitoring-content-admin';
import { ansafePatientPortal } from './ansafe/patient-portal';
import { ansafeStatCount } from './ansafe/stat-count';
import { angsmartHandover, angsmartLaporanKeperawatan } from './angsmart/handover';
import {
    angsmartNursingCareActionList,
    angsmartNursingCareForm,
    angsmartNursingCarePage,
    angsmartPatientSearchSelect,
} from './angsmart/nursing-care';
import { angsmartPatientTable } from './angsmart/patient-table';
import { angsmartReportFilters } from './angsmart/reports';
import { initAngsmartSessionFlash } from './angsmart/session-flash';
import { initAnsafeSessionFlash } from './ansafe/session-flash';
import { initAnsafePatientSessionFlash } from './ansafe/patient/session-flash';
import { integrationPatientCrud } from './integration/patient-management';
import { integrationNurseCrud } from './integration/nurse-management';
import { integrationPasswordAttention } from './integration/password-credential';
import { surgicareGuideContentAdmin } from './surgicare/guide-content-admin';
import { surgicareGuideQuizAdmin } from './surgicare/guide-quiz-admin';
import { surgicareMonitoringTable } from './surgicare/monitoring-table';
import { surgicareDashboardIncompleteTable } from './surgicare/dashboard-incomplete-table';
import { surgicarePatientTable } from './surgicare/patient-table';
import { surgicareFamilyQuestionNotes } from './surgicare/patient/family-question-notes';
import { surgicarePatientEducationChecklist } from './surgicare/patient/education-checklist';
import { surgicarePatientUnderstandingCheck } from './surgicare/patient/understanding-check-quiz';
import { initSurgicareWelcomeAlert } from './surgicare/patient/welcome-alert';
import {
    initSurgicarePatientPortalAlerts,
    showPatientNavLockAlert,
} from './surgicare/patient/portal-alerts';
import { facilityCarousel, landingFooterAccordion, landingPage } from './landing';
import { adminProfileDrawer } from './clinical/profile-drawer';
import { portalShell } from './portal/shell';

window.Alpine = Alpine;

Alpine.data('ansafePatientTable', (patients, options = {}) =>
    ansafePatientTable(patients, options),
);
Alpine.data('ansafeEducationGallery', (videos, categories, formInitial, openCreateModal) =>
    ansafeEducationGallery(videos, categories, formInitial, openCreateModal),
);
Alpine.data('ansafePatientPortal', (videos, understoodIds, categoryNames, categories) =>
    ansafePatientPortal(videos, understoodIds, categoryNames, categories),
);
Alpine.data('ansafeFamilyMonitoringChecklist', (config) => ansafeFamilyMonitoringChecklist(config));
Alpine.data('ansafeFamilyMonitoringContentAdmin', (config) => ansafeFamilyMonitoringContentAdmin(config));
Alpine.data('ansafeLiveDatetime', () => ansafeLiveDatetime());
Alpine.data('ansafeEducationFormGuard', (initial) => ansafeEducationFormGuard(initial));
Alpine.data('ansafeEducationVideoActions', () => ansafeEducationVideoActions());
Alpine.data('ansafeStatCount', (target) => ansafeStatCount(target));

Alpine.data('angsmartStatCount', (target) => ansafeStatCount(target));
Alpine.data('surgicareStatCount', (target) => ansafeStatCount(target));

Alpine.data('angsmartPatientTable', (patients, options = {}) =>
    angsmartPatientTable(patients, options),
);
Alpine.data('angsmartNursingCareForm', (initialActionType) => angsmartNursingCareForm(initialActionType));
Alpine.data('angsmartNursingCareActionList', (actions, options) => angsmartNursingCareActionList(actions, options));
Alpine.data(
    'angsmartNursingCarePage',
    (patients, initialSlug, initialPanelHtml, panelUrlTemplate, initialTab) =>
        angsmartNursingCarePage(patients, initialSlug, initialPanelHtml, panelUrlTemplate, initialTab),
);
Alpine.data('angsmartPatientSearchSelect', (patients, selectedSlug) =>
    angsmartPatientSearchSelect(patients, selectedSlug),
);
Alpine.data('angsmartHandover', (details, defaultSlug) => angsmartHandover(details, defaultSlug));
Alpine.data(
    'angsmartLaporanKeperawatan',
    (details, defaultSlug, defaultCurrentNurse, lastHandoverBySlug, historyRows, registeredNurses) =>
        angsmartLaporanKeperawatan(
            details,
            defaultSlug,
            defaultCurrentNurse,
            lastHandoverBySlug,
            historyRows,
            registeredNurses,
        ),
);
Alpine.data('angsmartReportFilters', (rows) => angsmartReportFilters(rows));

Alpine.data(
    'integrationPatientCrud',
    (
        patients,
        admissionHistory,
        readmissionCandidates,
        emptyModuleBadges,
        phaseOptions,
        genderOptions,
        api,
        pageMode,
    ) =>
        integrationPatientCrud(
            patients,
            admissionHistory,
            readmissionCandidates,
            emptyModuleBadges,
            phaseOptions,
            genderOptions,
            api,
            pageMode ?? 'active',
        ),
);

Alpine.data('integrationNurseCrud', (initialNurses, api) =>
    integrationNurseCrud(initialNurses, api),
);
Alpine.data('integrationPasswordAttention', (initialRows, api) =>
    integrationPasswordAttention(initialRows, api),
);

Alpine.data('surgicareDashboardIncompleteTable', (initialRows, options = {}) =>
    surgicareDashboardIncompleteTable(initialRows, options),
);
Alpine.data('surgicarePatientTable', (patients, options = {}) =>
    surgicarePatientTable(patients, options),
);
Alpine.data('surgicareMonitoringTable', (rows) => surgicareMonitoringTable(rows));
Alpine.data('surgicareGuideContentAdmin', (config) => surgicareGuideContentAdmin(config));
Alpine.data('surgicareGuideQuizAdmin', (config) => surgicareGuideQuizAdmin(config));
Alpine.data('surgicarePatientEducationChecklist', (config) => surgicarePatientEducationChecklist(config));
Alpine.data('surgicareFamilyQuestionNotes', (config) => surgicareFamilyQuestionNotes(config));
Alpine.data('surgicarePatientUnderstandingCheck', (config) =>
    surgicarePatientUnderstandingCheck(config),
);

Alpine.data('landingPage', landingPage);
Alpine.data('landingFooterAccordion', landingFooterAccordion);
Alpine.data('facilityCarousel', (slideCount) => facilityCarousel(slideCount));
Alpine.data('portalShell', portalShell);
Alpine.data('adminProfileDrawer', adminProfileDrawer);

const welcomeConfigEl = document.getElementById('surgicare-welcome-alert-config');
if (welcomeConfigEl?.textContent?.trim()) {
    initSurgicareWelcomeAlert(JSON.parse(welcomeConfigEl.textContent));
}

window.surgicarePatientNavLockAlert = showPatientNavLockAlert;
initSurgicarePatientPortalAlerts();
initAngsmartSessionFlash();
initAnsafeSessionFlash();
initAnsafePatientSessionFlash();

Alpine.start();

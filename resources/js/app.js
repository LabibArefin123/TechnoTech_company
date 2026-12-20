import "./bootstrap";

import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();

// 🔥 IMPORT ALL YOUR CUSTOM JS (NO <script> TAGS)

import "../js/custom_frontend/sweet_alert.js";
import "./custom_frontend/custom_top_bar/top_bar_1.js";
import "./custom_frontend/custom_top_bar/top_bar_2.js";
import "./custom_frontend/custom_top_bar/top_bar_3.js";
import "../js/custom_frontend/custom_top_map.js";
import "../js/custom_frontend/custom_top_map_button.js";
import "../js/custom_frontend/custom_banner.js";
import "../js/custom_frontend/custom_skill.js";
import "../js/custom_frontend/language.js";
import "../js/custom_frontend/scroll_progress.js";
import "../js/custom_frontend/custom_back_top_button.js";
import "../js/custom_frontend/custom_footer_modal.js";
import "../js/custom_frontend/open_quote_modal.js";
import "../js/custom_frontend/developer_mode.js";

// 🔥 SETTINGS MODULE (ES MODULE)
import "../js/custom_frontend/setting_modal/init.js";

// 🔥 LOGIN PAGE PART
import "../js/custom_frontend/login_page/about.js";
import "./custom_frontend/problem_part/problem.js";

// 🔥 CONTACT PAGE PART
import "../js/custom_frontend/contact_page/custom_contact.js";

import "../js/custom_frontend/switcher_part/login_switcher.js";

console.log("✅ App.js loaded successfully");

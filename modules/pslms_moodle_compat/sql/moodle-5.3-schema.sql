-- Moodle 5.3 schema ported as-is: 501 tables, mdl_ prefix, for compatibility with old installations.
CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_checks` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `checktype` VARCHAR(64) NULL,
  `shortname` VARCHAR(64) NULL,
  `checkgroup` BIGINT NULL DEFAULT 0,
  `status` INT NOT NULL,
  `severity` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `checktype` (`checktype`),
  KEY `checkgroup` (`checkgroup`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_process` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `item` VARCHAR(64) NULL,
  `contextid` INT NULL,
  `innercontextid` INT NULL,
  `timecreated` BIGINT NULL,
  `timecompleted` BIGINT NULL,
  PRIMARY KEY (`id`),
  KEY `timecompleted` (`timecompleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_areas` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `contextid` INT NULL,
  `component` VARCHAR(100) NULL,
  `tablename` VARCHAR(40) NULL,
  `fieldorarea` VARCHAR(50) NULL,
  `itemid` INT NULL,
  `filename` VARCHAR(1333) NULL,
  `reftable` VARCHAR(40) NULL,
  `refid` INT NULL,
  `cmid` INT NULL,
  `courseid` INT NULL,
  `categoryid` INT NULL,
  PRIMARY KEY (`id`),
  KEY `coursecm` (`courseid`,`cmid`),
  KEY `tablefield` (`type`,`tablename`,`itemid`,`fieldorarea`),
  KEY `file` (`type`,`contextid`,`component`,`fieldorarea`,`itemid`),
  KEY `reftable` (`reftable`,`refid`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_content` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `areaid` INT NOT NULL,
  `contenthash` VARCHAR(40) NOT NULL,
  `iscurrent` INT NOT NULL DEFAULT 0,
  `status` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `timechecked` INT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `iscurrent` (`iscurrent`,`areaid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_results` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contentid` INT NULL,
  `checkid` INT NOT NULL,
  `errorcount` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `areacheck` (`contentid`,`checkid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_errors` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `resultid` INT NOT NULL,
  `linenumber` INT NOT NULL DEFAULT 0,
  `errordata` LONGTEXT NULL,
  `htmlcode` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_summary` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `status` INT NULL,
  `activities` INT NULL,
  `activitiespassed` INT NULL,
  `activitiesfailed` INT NULL,
  `errorschecktype1` INT NULL,
  `errorschecktype2` INT NULL,
  `errorschecktype3` INT NULL,
  `errorschecktype4` INT NULL,
  `errorschecktype5` INT NULL,
  `errorschecktype6` INT NULL,
  `errorschecktype7` INT NULL,
  `failedchecktype1` INT NULL,
  `failedchecktype2` INT NULL,
  `failedchecktype3` INT NULL,
  `failedchecktype4` INT NULL,
  `failedchecktype5` INT NULL,
  `failedchecktype6` INT NULL,
  `failedchecktype7` INT NULL,
  `percentchecktype1` INT NULL,
  `percentchecktype2` INT NULL,
  `percentchecktype3` INT NULL,
  `percentchecktype4` INT NULL,
  `percentchecktype5` INT NULL,
  `percentchecktype6` INT NULL,
  `percentchecktype7` INT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_cache_check` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `status` INT NULL,
  `checkid` INT NULL,
  `checkcount` INT NULL,
  `errorcount` INT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `errorcount` (`errorcount`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_cache_acts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `status` INT NULL,
  `component` VARCHAR(64) NULL,
  `totalactivities` INT NULL,
  `failedactivities` INT NULL,
  `passedactivities` INT NULL,
  `errorcount` INT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_brickfield_schedule` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextlevel` INT NOT NULL DEFAULT 50,
  `instanceid` INT NOT NULL,
  `contextid` INT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `timeanalyzed` INT NULL DEFAULT 0,
  `timemodified` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courseidx` (`contextlevel`,`instanceid`),
  KEY `statusidx` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_cohortroles` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `cohortid` INT NOT NULL,
  `roleid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cohortuserrole` (`cohortid`,`roleid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_customlang` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lang` VARCHAR(20) NOT NULL,
  `componentid` INT NOT NULL,
  `stringid` VARCHAR(255) NOT NULL,
  `original` LONGTEXT NOT NULL,
  `master` LONGTEXT NULL,
  `local` LONGTEXT NULL,
  `timemodified` INT NOT NULL,
  `timecustomized` INT NULL,
  `outdated` INT NULL DEFAULT 0,
  `modified` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lang_component_string` (`lang`,`componentid`,`stringid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_customlang_components` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `version` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_request` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `comments` LONGTEXT NULL,
  `commentsformat` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `requestedby` INT NOT NULL DEFAULT 0,
  `status` INT NOT NULL DEFAULT 0,
  `dpo` INT NULL DEFAULT 0,
  `dpocomment` LONGTEXT NULL,
  `dpocommentformat` INT NOT NULL DEFAULT 0,
  `systemapproved` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `creationmethod` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_purpose` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `lawfulbases` LONGTEXT NOT NULL,
  `sensitivedatareasons` LONGTEXT NULL,
  `retentionperiod` VARCHAR(255) NOT NULL,
  `protected` INT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_category` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_ctxinstance` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `purposeid` INT NULL,
  `categoryid` INT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tool_dataprivacy_ctxinstance_contextid` (`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_ctxlevel` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextlevel` INT NOT NULL,
  `purposeid` INT NULL,
  `categoryid` INT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tool_dataprivacy_ctxlevel_contextlevel` (`contextlevel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_ctxexpired` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `unexpiredroles` LONGTEXT NULL,
  `expiredroles` LONGTEXT NULL,
  `defaultexpired` INT NOT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tool_dataprivacy_ctxexpired_contextid` (`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_purposerole` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `purposeid` INT NOT NULL,
  `roleid` INT NOT NULL,
  `lawfulbases` LONGTEXT NULL,
  `sensitivedatareasons` LONGTEXT NULL,
  `retentionperiod` VARCHAR(255) NOT NULL,
  `protected` INT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purposerole` (`purposeid`,`roleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_contextlist` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_ctxlst_ctx` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `contextlistid` INT NOT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_dataprivacy_rqst_ctxlst` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `requestid` INT NOT NULL,
  `contextlistid` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tool_dataprivacy_rqst_ctxlst_requestid_contextlistid` (`requestid`,`contextlistid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_logstore_standard_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `eventname` VARCHAR(255) NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `action` VARCHAR(100) NOT NULL,
  `target` VARCHAR(100) NOT NULL,
  `objecttable` VARCHAR(50) NULL,
  `objectid` INT NULL,
  `crud` VARCHAR(1) NOT NULL,
  `edulevel` INT NOT NULL,
  `contextid` INT NOT NULL,
  `contextlevel` INT NOT NULL,
  `contextinstanceid` INT NOT NULL,
  `userid` INT NOT NULL,
  `courseid` INT NULL,
  `relateduserid` INT NULL,
  `anonymous` INT NOT NULL DEFAULT 0,
  `other` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `origin` VARCHAR(10) NULL,
  `ip` VARCHAR(45) NULL,
  `realuserid` INT NULL,
  PRIMARY KEY (`id`),
  KEY `timecreated` (`timecreated`),
  KEY `course-time` (`courseid`,`anonymous`,`timecreated`),
  KEY `user-module` (`userid`,`contextlevel`,`contextinstanceid`,`crud`,`edulevel`,`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_mfa` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `factor` VARCHAR(100) NOT NULL,
  `secret` VARCHAR(1333) NULL,
  `label` VARCHAR(1333) NULL,
  `timecreated` BIGINT NULL,
  `createdfromip` VARCHAR(100) NULL,
  `timemodified` BIGINT NULL,
  `lastverified` BIGINT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `lockcounter` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `factor` (`factor`),
  KEY `lockcounter` (`userid`,`factor`,`lockcounter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_mfa_secrets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `factor` VARCHAR(100) NOT NULL,
  `secret` VARCHAR(1333) NOT NULL,
  `timecreated` BIGINT NOT NULL,
  `expiry` BIGINT NOT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `sessionid` VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  KEY `factor` (`factor`),
  KEY `expiry` (`expiry`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_mfa_auth` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `lastverified` BIGINT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_monitor_rules` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL,
  `name` VARCHAR(254) NOT NULL,
  `userid` INT NOT NULL,
  `courseid` INT NOT NULL,
  `plugin` VARCHAR(254) NOT NULL,
  `eventname` VARCHAR(254) NOT NULL,
  `template` LONGTEXT NOT NULL,
  `templateformat` INT NOT NULL,
  `frequency` INT NOT NULL,
  `timewindow` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseanduser` (`courseid`,`userid`),
  KEY `eventname` (`eventname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_monitor_subscriptions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `ruleid` INT NOT NULL,
  `cmid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `lastnotificationsent` INT NOT NULL DEFAULT 0,
  `inactivedate` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseanduser` (`courseid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_monitor_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `sid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timesent` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sid_userid_timesent` (`sid`,`userid`,`timesent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_monitor_events` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `eventname` VARCHAR(254) NOT NULL,
  `contextid` INT NOT NULL,
  `contextlevel` INT NOT NULL,
  `contextinstanceid` INT NOT NULL,
  `link` VARCHAR(254) NOT NULL,
  `courseid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_policy` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 999,
  `currentversionid` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_policy_versions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `audience` INT NOT NULL DEFAULT 0,
  `archived` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `policyid` INT NOT NULL,
  `agreementstyle` INT NOT NULL DEFAULT 0,
  `optional` INT NOT NULL DEFAULT 0,
  `revision` VARCHAR(1333) NOT NULL,
  `summary` LONGTEXT NOT NULL,
  `summaryformat` INT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `contentformat` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_policy_acceptances` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `policyversionid` INT NOT NULL,
  `userid` INT NOT NULL,
  `status` INT NULL,
  `lang` VARCHAR(30) NOT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `note` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tool_policy_acceptances_policyversionid_userid` (`policyversionid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_recyclebin_course` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `section` INT NOT NULL,
  `module` INT NOT NULL,
  `name` VARCHAR(1333) NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `timecreated` (`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_recyclebin_category` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `categoryid` INT NOT NULL,
  `shortname` VARCHAR(1333) NOT NULL,
  `fullname` VARCHAR(1333) NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `timecreated` (`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_usertours_tours` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `pathmatch` VARCHAR(255) NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `endtourlabel` VARCHAR(255) NULL,
  `configdata` LONGTEXT NOT NULL,
  `displaystepnumbers` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tool_usertours_steps` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `tourid` INT NOT NULL,
  `title` LONGTEXT NULL,
  `content` LONGTEXT NULL,
  `contentformat` INT NOT NULL DEFAULT 0,
  `targettype` INT NOT NULL,
  `targetvalue` LONGTEXT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `configdata` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `orderedsteps` (`tourid`,`sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_auth_lti_linked_login` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `issuer` LONGTEXT NOT NULL,
  `issuer256` VARCHAR(64) NOT NULL,
  `sub` VARCHAR(255) NOT NULL,
  `sub256` VARCHAR(64) NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_auth_lti_linked_login_userid_issuer256_sub256` (`userid`,`issuer256`,`sub256`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_auth_oauth2_linked_login` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `userid` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `username` VARCHAR(255) NOT NULL,
  `email` LONGTEXT NOT NULL,
  `confirmtoken` VARCHAR(64) NOT NULL,
  `confirmtokenexpires` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_auth_oauth2_linked_login_userid_issuerid_username` (`userid`,`issuerid`,`username`),
  KEY `search_index` (`issuerid`,`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block_recent_activity` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `cmid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `userid` INT NOT NULL,
  `action` INT NOT NULL,
  `modname` VARCHAR(20) NULL,
  PRIMARY KEY (`id`),
  KEY `coursetime` (`courseid`,`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block_recentlyaccesseditems` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `cmid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timeaccess` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-courseid-cmid` (`userid`,`courseid`,`cmid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block_rss_client` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `title` LONGTEXT NOT NULL,
  `preferredtitle` VARCHAR(64) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `shared` INT NOT NULL DEFAULT 0,
  `url` VARCHAR(255) NOT NULL,
  `skiptime` INT NOT NULL DEFAULT 0,
  `skipuntil` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_communication_customlink` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `commid` INT NOT NULL,
  `url` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_matrix_room` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `commid` INT NOT NULL,
  `roomid` VARCHAR(255) NULL,
  `topic` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_flatfile` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` VARCHAR(30) NOT NULL,
  `roleid` INT NOT NULL,
  `userid` INT NOT NULL,
  `courseid` INT NOT NULL,
  `timestart` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_tools` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `enrolid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `ltiversion` VARCHAR(15) NOT NULL DEFAULT 'LTI-1p3',
  `institution` VARCHAR(40) NOT NULL,
  `lang` VARCHAR(30) NOT NULL DEFAULT 'en',
  `timezone` VARCHAR(100) NOT NULL DEFAULT '99',
  `maxenrolled` INT NOT NULL DEFAULT 0,
  `maildisplay` INT NOT NULL DEFAULT 2,
  `city` VARCHAR(120) NOT NULL,
  `country` VARCHAR(2) NOT NULL,
  `gradesync` INT NOT NULL DEFAULT 0,
  `gradesynccompletion` INT NOT NULL DEFAULT 0,
  `membersync` INT NOT NULL DEFAULT 0,
  `membersyncmode` INT NOT NULL DEFAULT 0,
  `roleinstructor` INT NOT NULL,
  `rolelearner` INT NOT NULL,
  `secret` LONGTEXT NULL,
  `uuid` VARCHAR(36) NULL,
  `provisioningmodelearner` INT NULL,
  `provisioningmodeinstructor` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_enrol_lti_tools_uuid` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_users` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `toolid` INT NOT NULL,
  `serviceurl` LONGTEXT NULL,
  `sourceid` LONGTEXT NULL,
  `ltideploymentid` INT NULL,
  `consumerkey` LONGTEXT NULL,
  `consumersecret` LONGTEXT NULL,
  `membershipsurl` LONGTEXT NULL,
  `membershipsid` LONGTEXT NULL,
  `lastgrade` DECIMAL(10,5) NULL,
  `lastaccess` INT NULL,
  `timecreated` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_consumer` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `consumerkey256` VARCHAR(255) NOT NULL,
  `consumerkey` LONGTEXT NULL,
  `secret` VARCHAR(1024) NOT NULL,
  `ltiversion` VARCHAR(10) NULL,
  `consumername` VARCHAR(255) NULL,
  `consumerversion` VARCHAR(255) NULL,
  `consumerguid` VARCHAR(1024) NULL,
  `profile` LONGTEXT NULL,
  `toolproxy` LONGTEXT NULL,
  `settings` LONGTEXT NULL,
  `protected` INT NOT NULL,
  `enabled` INT NOT NULL,
  `enablefrom` INT NULL,
  `enableuntil` INT NULL,
  `lastaccess` INT NULL,
  `created` INT NOT NULL,
  `updated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consumerkey256_uniq` (`consumerkey256`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_tool_proxy` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `toolproxykey` VARCHAR(32) NOT NULL,
  `consumerid` BIGINT NOT NULL,
  `toolproxy` LONGTEXT NOT NULL,
  `created` INT NOT NULL,
  `updated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_enrol_lti_lti2_tool_proxy_toolproxykey` (`toolproxykey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_context` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `consumerid` BIGINT NOT NULL,
  `lticontextkey` VARCHAR(255) NOT NULL,
  `type` VARCHAR(100) NULL,
  `settings` LONGTEXT NULL,
  `created` INT NOT NULL,
  `updated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_nonce` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `consumerid` BIGINT NOT NULL,
  `value` VARCHAR(64) NOT NULL,
  `expires` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_resource_link` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `contextid` BIGINT NULL,
  `consumerid` BIGINT NULL,
  `ltiresourcelinkkey` VARCHAR(255) NOT NULL,
  `settings` LONGTEXT NULL,
  `primaryresourcelinkid` BIGINT NULL,
  `shareapproved` INT NULL,
  `created` INT NOT NULL,
  `updated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_share_key` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `sharekey` VARCHAR(32) NOT NULL,
  `resourcelinkid` BIGINT NOT NULL,
  `autoapprove` INT NOT NULL,
  `expires` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_enrol_lti_lti2_share_key_sharekey` (`sharekey`),
  UNIQUE KEY `uniq_enrol_lti_lti2_share_key_resourcelinkid` (`resourcelinkid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_lti2_user_result` (
  `id` BIGINT AUTO_INCREMENT NOT NULL,
  `resourcelinkid` BIGINT NOT NULL,
  `ltiuserkey` VARCHAR(255) NOT NULL,
  `ltiresultsourcedid` VARCHAR(1024) NOT NULL,
  `created` INT NOT NULL,
  `updated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_tool_consumer_map` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `toolid` BIGINT NOT NULL,
  `consumerid` BIGINT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_app_registration` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `platformid` LONGTEXT NULL,
  `clientid` VARCHAR(1333) NULL,
  `uniqueid` VARCHAR(255) NOT NULL,
  `platformclienthash` VARCHAR(64) NULL,
  `platformuniqueidhash` VARCHAR(64) NULL,
  `authenticationrequesturl` LONGTEXT NULL,
  `jwksurl` LONGTEXT NULL,
  `accesstokenurl` LONGTEXT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_enrol_lti_app_registration_uniqueid` (`uniqueid`),
  UNIQUE KEY `platformclienthash` (`platformclienthash`),
  UNIQUE KEY `platformuniqueidhash` (`platformuniqueidhash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_deployment` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `deploymentid` VARCHAR(255) NOT NULL,
  `platformid` INT NOT NULL,
  `legacyconsumerkey` VARCHAR(255) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `platformid-deploymentid` (`platformid`,`deploymentid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_resource_link` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `resourcelinkid` VARCHAR(255) NOT NULL,
  `ltideploymentid` INT NOT NULL,
  `resourceid` INT NOT NULL,
  `lticontextid` INT NULL,
  `lineitemsservice` VARCHAR(1333) NULL,
  `lineitemservice` VARCHAR(1333) NULL,
  `lineitemscope` VARCHAR(255) NULL,
  `resultscope` VARCHAR(255) NULL,
  `scorescope` VARCHAR(255) NULL,
  `contextmembershipsurl` VARCHAR(1333) NULL,
  `nrpsserviceversions` VARCHAR(255) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resourcelinkid-ltideploymentid` (`resourcelinkid`,`ltideploymentid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_context` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` VARCHAR(255) NOT NULL,
  `ltideploymentid` INT NOT NULL,
  `type` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ltideploymentid-contextid` (`ltideploymentid`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_lti_user_resource_link` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `ltiuserid` INT NOT NULL,
  `resourcelinkid` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ltiuserid-resourcelinkid` (`ltiuserid`,`resourcelinkid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol_paypal` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `business` VARCHAR(255) NOT NULL,
  `receiver_email` VARCHAR(255) NOT NULL,
  `receiver_id` VARCHAR(255) NOT NULL,
  `item_name` VARCHAR(255) NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `instanceid` INT NOT NULL DEFAULT 0,
  `memo` VARCHAR(255) NOT NULL,
  `tax` VARCHAR(255) NOT NULL,
  `option_name1` VARCHAR(255) NOT NULL,
  `option_selection1_x` VARCHAR(255) NOT NULL,
  `option_name2` VARCHAR(255) NOT NULL,
  `option_selection2_x` VARCHAR(255) NOT NULL,
  `payment_status` VARCHAR(255) NOT NULL,
  `pending_reason` VARCHAR(255) NOT NULL,
  `reason_code` VARCHAR(30) NOT NULL,
  `txn_id` VARCHAR(255) NOT NULL,
  `parent_txn_id` VARCHAR(255) NOT NULL,
  `payment_type` VARCHAR(30) NOT NULL,
  `timeupdated` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `business` (`business`),
  KEY `receiver_email` (`receiver_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_guide_criteria` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `definitionid` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `shortname` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `descriptionmarkers` LONGTEXT NULL,
  `descriptionmarkersformat` INT NULL,
  `maxscore` DECIMAL(10,5) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_guide_fillings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `instanceid` INT NOT NULL,
  `criterionid` INT NOT NULL,
  `remark` LONGTEXT NULL,
  `remarkformat` INT NULL,
  `score` DECIMAL(10,5) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_gradingform_guide_fillings_instanceid_criterionid` (`instanceid`,`criterionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_guide_comments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `definitionid` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_rubric_criteria` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `definitionid` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_rubric_levels` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `criterionid` INT NOT NULL,
  `score` DECIMAL(10,5) NOT NULL,
  `definition` LONGTEXT NULL,
  `definitionformat` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradingform_rubric_fillings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `instanceid` INT NOT NULL,
  `criterionid` INT NOT NULL,
  `levelid` INT NULL,
  `remark` LONGTEXT NULL,
  `remarkformat` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_gradingform_rubric_fillings_instanceid_criterionid` (`instanceid`,`criterionid`),
  KEY `ix_levelid` (`levelid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_gradepenalty_duedate_rule` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `overdueby` INT NOT NULL,
  `penalty` DOUBLE NOT NULL,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `contextid_idx` (`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_config_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_config_plugins` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `plugin` VARCHAR(100) NOT NULL DEFAULT 'core',
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_config_plugins_plugin_name` (`plugin`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_config_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `plugin` VARCHAR(100) NULL,
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NULL,
  `oldvalue` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_upgrade_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL,
  `plugin` VARCHAR(100) NULL,
  `version` VARCHAR(100) NULL,
  `targetversion` VARCHAR(100) NULL,
  `info` VARCHAR(255) NOT NULL,
  `details` LONGTEXT NULL,
  `backtrace` LONGTEXT NULL,
  `userid` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `timemodified` (`timemodified`),
  KEY `type-timemodified` (`type`,`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `category` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `fullname` VARCHAR(1333) NOT NULL,
  `shortname` VARCHAR(255) NOT NULL,
  `idnumber` VARCHAR(100) NOT NULL,
  `summary` LONGTEXT NULL,
  `summaryformat` INT NOT NULL DEFAULT 0,
  `format` VARCHAR(21) NOT NULL DEFAULT 'topics',
  `showgrades` INT NOT NULL DEFAULT 1,
  `newsitems` INT NOT NULL DEFAULT 1,
  `startdate` INT NOT NULL DEFAULT 0,
  `enddate` INT NOT NULL DEFAULT 0,
  `relativedatesmode` INT NOT NULL DEFAULT 0,
  `marker` INT NOT NULL DEFAULT 0,
  `maxbytes` INT NOT NULL DEFAULT 0,
  `legacyfiles` INT NOT NULL DEFAULT 0,
  `showreports` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 1,
  `visibleold` INT NOT NULL DEFAULT 1,
  `downloadcontent` INT NULL,
  `groupmode` INT NOT NULL DEFAULT 0,
  `groupmodeforce` INT NOT NULL DEFAULT 0,
  `defaultgroupingid` INT NOT NULL DEFAULT 0,
  `lang` VARCHAR(30) NOT NULL,
  `calendartype` VARCHAR(30) NOT NULL,
  `theme` VARCHAR(50) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `requested` INT NOT NULL DEFAULT 0,
  `enablecompletion` INT NOT NULL DEFAULT 0,
  `completionnotify` INT NOT NULL DEFAULT 0,
  `cacherev` INT NOT NULL DEFAULT 0,
  `originalcourseid` INT NULL,
  `showactivitydates` INT NOT NULL DEFAULT 1,
  `showcompletionconditions` INT NULL,
  `pdfexportfont` VARCHAR(50) NULL,
  `enableaitools` INT NULL,
  `deletioninprogress` INT NULL,
  PRIMARY KEY (`id`),
  KEY `category` (`category`),
  KEY `idnumber` (`idnumber`),
  KEY `shortname` (`shortname`),
  KEY `sortorder` (`sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `idnumber` VARCHAR(100) NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `parent` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `coursecount` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 1,
  `visibleold` INT NOT NULL DEFAULT 1,
  `timemodified` INT NOT NULL DEFAULT 0,
  `depth` INT NOT NULL DEFAULT 0,
  `path` VARCHAR(255) NOT NULL,
  `theme` VARCHAR(50) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_completion_aggr_methd` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `criteriatype` INT NULL,
  `method` INT NOT NULL DEFAULT 0,
  `value` DECIMAL(10,5) NULL,
  PRIMARY KEY (`id`),
  KEY `course` (`course`),
  KEY `criteriatype` (`criteriatype`),
  UNIQUE KEY `coursecriteriatype` (`course`,`criteriatype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_completion_criteria` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `criteriatype` INT NOT NULL DEFAULT 0,
  `module` VARCHAR(100) NULL,
  `moduleinstance` INT NULL,
  `courseinstance` INT NULL,
  `enrolperiod` INT NULL,
  `timeend` INT NULL,
  `gradepass` DECIMAL(10,5) NULL,
  `role` INT NULL,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_completion_crit_compl` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `course` INT NOT NULL DEFAULT 0,
  `criteriaid` INT NOT NULL DEFAULT 0,
  `gradefinal` DECIMAL(10,5) NULL,
  `unenroled` INT NULL,
  `timecompleted` INT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `course` (`course`),
  KEY `criteriaid` (`criteriaid`),
  KEY `timecompleted` (`timecompleted`),
  UNIQUE KEY `useridcoursecriteriaid` (`userid`,`course`,`criteriaid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_completions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `course` INT NOT NULL DEFAULT 0,
  `timeenrolled` INT NOT NULL DEFAULT 0,
  `timestarted` INT NOT NULL DEFAULT 0,
  `timecompleted` INT NULL,
  `reaggregate` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `course` (`course`),
  KEY `timecompleted` (`timecompleted`),
  UNIQUE KEY `useridcourse` (`userid`,`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_communication` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `instanceid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `instancetype` VARCHAR(100) NOT NULL,
  `provider` VARCHAR(100) NOT NULL,
  `roomname` VARCHAR(255) NULL,
  `avatarfilename` VARCHAR(100) NULL,
  `active` INT NOT NULL DEFAULT 1,
  `avatarsynced` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_communication_user` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `commid` INT NOT NULL,
  `userid` INT NOT NULL,
  `synced` INT NOT NULL DEFAULT 0,
  `deleted` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_enrol` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `enrol` VARCHAR(20) NOT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NULL,
  `enrolperiod` INT NULL DEFAULT 0,
  `enrolstartdate` INT NULL DEFAULT 0,
  `enrolenddate` INT NULL DEFAULT 0,
  `expirynotify` INT NULL DEFAULT 0,
  `expirythreshold` INT NULL DEFAULT 0,
  `notifyall` INT NULL DEFAULT 0,
  `password` VARCHAR(50) NULL,
  `cost` VARCHAR(20) NULL,
  `currency` VARCHAR(3) NULL,
  `roleid` INT NULL DEFAULT 0,
  `customint1` INT NULL,
  `customint2` INT NULL,
  `customint3` INT NULL,
  `customint4` INT NULL,
  `customint5` INT NULL,
  `customint6` INT NULL,
  `customint7` INT NULL,
  `customint8` INT NULL,
  `customchar1` VARCHAR(255) NULL,
  `customchar2` VARCHAR(255) NULL,
  `customchar3` VARCHAR(1333) NULL,
  `customdec1` DECIMAL(12,7) NULL,
  `customdec2` DECIMAL(12,7) NULL,
  `customtext1` LONGTEXT NULL,
  `customtext2` LONGTEXT NULL,
  `customtext3` LONGTEXT NULL,
  `customtext4` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `enrol` (`enrol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_enrolments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `enrolid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timestart` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 2147483647,
  `modifierid` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrolid-userid` (`enrolid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_modules` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `module` INT NOT NULL DEFAULT 0,
  `instance` INT NOT NULL DEFAULT 0,
  `section` INT NOT NULL DEFAULT 0,
  `idnumber` VARCHAR(100) NULL,
  `added` INT NOT NULL DEFAULT 0,
  `score` INT NOT NULL DEFAULT 0,
  `indent` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 1,
  `visibleoncoursepage` INT NOT NULL DEFAULT 1,
  `visibleold` INT NOT NULL DEFAULT 1,
  `groupmode` INT NOT NULL DEFAULT 0,
  `groupingid` INT NOT NULL DEFAULT 0,
  `completion` INT NOT NULL DEFAULT 0,
  `completiongradeitemnumber` INT NULL,
  `completionview` INT NOT NULL DEFAULT 0,
  `completionexpected` INT NOT NULL DEFAULT 0,
  `completionpassgrade` INT NOT NULL DEFAULT 0,
  `showdescription` INT NOT NULL DEFAULT 0,
  `availability` LONGTEXT NULL,
  `deletioninprogress` INT NOT NULL DEFAULT 0,
  `downloadcontent` INT NULL DEFAULT 1,
  `lang` VARCHAR(30) NULL,
  `enableaitools` INT NULL,
  `enabledaiactions` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `visible` (`visible`),
  KEY `course` (`course`),
  KEY `module` (`module`),
  KEY `instance` (`instance`),
  KEY `idnumber-course` (`idnumber`,`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_modules_completion` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `coursemoduleid` INT NOT NULL,
  `userid` INT NOT NULL,
  `completionstate` INT NOT NULL,
  `overrideby` INT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `coursemoduleid` (`coursemoduleid`),
  UNIQUE KEY `userid-coursemoduleid` (`userid`,`coursemoduleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_sections` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `section` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NULL,
  `summary` LONGTEXT NULL,
  `summaryformat` INT NOT NULL DEFAULT 0,
  `sequence` LONGTEXT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  `availability` LONGTEXT NULL,
  `component` VARCHAR(100) NULL,
  `itemid` INT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_section` (`course`,`section`),
  KEY `component_itemid` (`component`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_request` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `fullname` VARCHAR(1333) NOT NULL,
  `shortname` VARCHAR(255) NOT NULL,
  `summary` LONGTEXT NOT NULL,
  `summaryformat` INT NOT NULL DEFAULT 0,
  `category` INT NOT NULL DEFAULT 0,
  `reason` LONGTEXT NOT NULL,
  `requester` INT NOT NULL DEFAULT 0,
  `password` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `shortname` (`shortname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_format_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `format` VARCHAR(21) NOT NULL,
  `sectionid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `formatoption` (`courseid`,`format`,`sectionid`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_filter_active` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `filter` VARCHAR(32) NOT NULL,
  `contextid` INT NOT NULL,
  `active` INT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contextid-filter` (`contextid`,`filter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_filter_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `filter` VARCHAR(32) NOT NULL,
  `contextid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contextid-filter-name` (`contextid`,`filter`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_event` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` LONGTEXT NOT NULL,
  `description` LONGTEXT NOT NULL,
  `format` INT NOT NULL DEFAULT 0,
  `categoryid` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `repeatid` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `modulename` VARCHAR(20) NOT NULL,
  `instance` INT NOT NULL DEFAULT 0,
  `type` INT NOT NULL DEFAULT 0,
  `eventtype` VARCHAR(20) NOT NULL,
  `timestart` INT NOT NULL DEFAULT 0,
  `timeduration` INT NOT NULL DEFAULT 0,
  `timesort` INT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  `uuid` VARCHAR(255) NOT NULL,
  `sequence` INT NOT NULL DEFAULT 1,
  `timemodified` INT NOT NULL DEFAULT 0,
  `subscriptionid` INT NULL,
  `priority` INT NULL,
  `location` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `userid` (`userid`),
  KEY `timestart` (`timestart`),
  KEY `timeduration` (`timeduration`),
  KEY `uuid` (`uuid`),
  KEY `type-timesort` (`type`,`timesort`),
  KEY `groupid-courseid-categoryid-visible-userid` (`groupid`,`courseid`,`categoryid`,`visible`,`userid`),
  KEY `eventtype` (`eventtype`),
  KEY `component` (`component`,`eventtype`,`instance`),
  KEY `modulename-instance-eventtype` (`modulename`,`instance`,`eventtype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_cache_filters` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `filter` VARCHAR(32) NOT NULL,
  `version` INT NOT NULL DEFAULT 0,
  `md5key` VARCHAR(32) NOT NULL,
  `rawtext` LONGTEXT NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `filter_md5key` (`filter`,`md5key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `time` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `ip` VARCHAR(45) NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `module` VARCHAR(20) NOT NULL,
  `cmid` INT NOT NULL DEFAULT 0,
  `action` VARCHAR(40) NOT NULL,
  `url` VARCHAR(100) NOT NULL,
  `info` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course-module-action` (`course`,`module`,`action`),
  KEY `time` (`time`),
  KEY `action` (`action`),
  KEY `userid-course` (`userid`,`course`),
  KEY `cmid` (`cmid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_log_queries` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `qtype` INT NOT NULL,
  `sqltext` LONGTEXT NOT NULL,
  `sqlparams` LONGTEXT NULL,
  `error` INT NOT NULL DEFAULT 0,
  `info` LONGTEXT NULL,
  `backtrace` LONGTEXT NULL,
  `exectime` DECIMAL(10,5) NOT NULL,
  `timelogged` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_log_display` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `module` VARCHAR(20) NOT NULL,
  `action` VARCHAR(40) NOT NULL,
  `mtable` VARCHAR(30) NOT NULL,
  `field` VARCHAR(200) NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `module-action` (`module`,`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `useridfrom` INT NOT NULL DEFAULT 0,
  `useridto` INT NOT NULL DEFAULT 0,
  `subject` LONGTEXT NULL,
  `fullmessage` LONGTEXT NULL,
  `fullmessageformat` INT NULL DEFAULT 0,
  `fullmessagehtml` LONGTEXT NULL,
  `smallmessage` LONGTEXT NULL,
  `notification` INT NULL DEFAULT 0,
  `contexturl` LONGTEXT NULL,
  `contexturlname` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timeuserfromdeleted` INT NOT NULL DEFAULT 0,
  `timeusertodeleted` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `eventtype` VARCHAR(100) NULL,
  `customdata` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `useridfromtodeleted` (`useridfrom`,`useridto`,`timeuserfromdeleted`,`timeusertodeleted`),
  KEY `useridfrom_timeuserfromdeleted_notification` (`useridfrom`,`timeuserfromdeleted`,`notification`),
  KEY `useridto_timeusertodeleted_notification` (`useridto`,`timeusertodeleted`,`notification`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_read` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `useridfrom` INT NOT NULL DEFAULT 0,
  `useridto` INT NOT NULL DEFAULT 0,
  `subject` LONGTEXT NULL,
  `fullmessage` LONGTEXT NULL,
  `fullmessageformat` INT NULL DEFAULT 0,
  `fullmessagehtml` LONGTEXT NULL,
  `smallmessage` LONGTEXT NULL,
  `notification` INT NULL DEFAULT 0,
  `contexturl` LONGTEXT NULL,
  `contexturlname` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timeread` INT NOT NULL DEFAULT 0,
  `timeuserfromdeleted` INT NOT NULL DEFAULT 0,
  `timeusertodeleted` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `eventtype` VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  KEY `useridfromtodeleted` (`useridfrom`,`useridto`,`timeuserfromdeleted`,`timeusertodeleted`),
  KEY `notificationtimeread` (`notification`,`timeread`),
  KEY `useridfrom_timeuserfromdeleted_notification` (`useridfrom`,`timeuserfromdeleted`,`notification`),
  KEY `useridto_timeusertodeleted_notification` (`useridto`,`timeusertodeleted`,`notification`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_messages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `useridfrom` INT NOT NULL,
  `conversationid` INT NOT NULL,
  `subject` LONGTEXT NULL,
  `fullmessage` LONGTEXT NULL,
  `fullmessageformat` INT NOT NULL DEFAULT 0,
  `fullmessagehtml` LONGTEXT NULL,
  `smallmessage` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `fullmessagetrust` INT NOT NULL DEFAULT 0,
  `customdata` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `conversationid_timecreated` (`conversationid`,`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_conversations` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL DEFAULT 1,
  `name` VARCHAR(255) NULL,
  `convhash` VARCHAR(40) NULL,
  `component` VARCHAR(100) NULL,
  `itemtype` VARCHAR(100) NULL,
  `itemid` INT NULL,
  `contextid` INT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`),
  KEY `convhash` (`convhash`),
  KEY `component-itemtype-itemid-contextid` (`component`,`itemtype`,`itemid`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_conversation_members` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `conversationid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_conversation_actions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `conversationid` INT NOT NULL,
  `action` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_user_actions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `messageid` INT NOT NULL,
  `action` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid_messageid_action` (`userid`,`messageid`,`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_notifications` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `useridfrom` INT NOT NULL,
  `useridto` INT NOT NULL,
  `subject` LONGTEXT NULL,
  `fullmessage` LONGTEXT NULL,
  `fullmessageformat` INT NOT NULL DEFAULT 0,
  `fullmessagehtml` LONGTEXT NULL,
  `smallmessage` LONGTEXT NULL,
  `component` VARCHAR(100) NULL,
  `eventtype` VARCHAR(100) NULL,
  `contexturl` LONGTEXT NULL,
  `contexturlname` LONGTEXT NULL,
  `timeread` INT NULL,
  `timecreated` INT NOT NULL,
  `customdata` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `useridfrom` (`useridfrom`),
  KEY `timecreated` (`timecreated`),
  KEY `timeread` (`timeread`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_contacts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `contactid` INT NOT NULL,
  `timecreated` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-contactid` (`userid`,`contactid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_contact_requests` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `requesteduserid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-requesteduserid` (`userid`,`requesteduserid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_users_blocked` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `blockeduserid` INT NOT NULL,
  `timecreated` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-blockeduserid` (`userid`,`blockeduserid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_modules` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(20) NOT NULL,
  `cron` INT NOT NULL DEFAULT 0,
  `lastcron` INT NOT NULL DEFAULT 0,
  `search` VARCHAR(255) NOT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_my_pages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NULL DEFAULT 0,
  `name` VARCHAR(200) NOT NULL,
  `private` INT NOT NULL DEFAULT 1,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_idx` (`userid`,`private`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_sessions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `state` INT NOT NULL DEFAULT 0,
  `sid` VARCHAR(128) NOT NULL,
  `userid` INT NOT NULL,
  `sessdata` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `firstip` VARCHAR(45) NULL,
  `lastip` VARCHAR(45) NULL,
  PRIMARY KEY (`id`),
  KEY `state` (`state`),
  UNIQUE KEY `sid` (`sid`),
  KEY `timecreated` (`timecreated`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `auth` VARCHAR(20) NOT NULL DEFAULT 'manual',
  `confirmed` INT NOT NULL DEFAULT 0,
  `policyagreed` INT NOT NULL DEFAULT 0,
  `deleted` INT NOT NULL DEFAULT 0,
  `suspended` INT NOT NULL DEFAULT 0,
  `mnethostid` INT NOT NULL DEFAULT 0,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `idnumber` VARCHAR(255) NOT NULL,
  `firstname` VARCHAR(100) NOT NULL,
  `lastname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `emailstop` INT NOT NULL DEFAULT 0,
  `phone1` VARCHAR(20) NOT NULL,
  `phone2` VARCHAR(20) NOT NULL,
  `institution` VARCHAR(255) NOT NULL,
  `department` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `city` VARCHAR(120) NOT NULL,
  `country` VARCHAR(2) NOT NULL,
  `lang` VARCHAR(30) NOT NULL DEFAULT 'en',
  `calendartype` VARCHAR(30) NOT NULL DEFAULT 'gregorian',
  `theme` VARCHAR(50) NOT NULL,
  `timezone` VARCHAR(100) NOT NULL DEFAULT '99',
  `firstaccess` INT NOT NULL DEFAULT 0,
  `lastaccess` INT NOT NULL DEFAULT 0,
  `lastlogin` INT NOT NULL DEFAULT 0,
  `currentlogin` INT NOT NULL DEFAULT 0,
  `lastip` VARCHAR(45) NOT NULL,
  `secret` VARCHAR(15) NOT NULL,
  `picture` INT NOT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 1,
  `mailformat` INT NOT NULL DEFAULT 1,
  `maildigest` INT NOT NULL DEFAULT 0,
  `maildisplay` INT NOT NULL DEFAULT 2,
  `autosubscribe` INT NOT NULL DEFAULT 1,
  `trackforums` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `trustbitmask` INT NOT NULL DEFAULT 0,
  `imagealt` VARCHAR(255) NULL,
  `lastnamephonetic` VARCHAR(255) NULL,
  `firstnamephonetic` VARCHAR(255) NULL,
  `middlename` VARCHAR(255) NULL,
  `alternatename` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`mnethostid`,`username`),
  KEY `deleted` (`deleted`),
  KEY `confirmed` (`confirmed`),
  KEY `firstname` (`firstname`),
  KEY `lastname` (`lastname`),
  KEY `city` (`city`),
  KEY `country` (`country`),
  KEY `lastaccess` (`lastaccess`),
  KEY `email` (`email`),
  KEY `auth` (`auth`),
  KEY `idnumber` (`idnumber`),
  KEY `firstnamephonetic` (`firstnamephonetic`),
  KEY `lastnamephonetic` (`lastnamephonetic`),
  KEY `middlename` (`middlename`),
  KEY `alternatename` (`alternatename`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_preferences` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-name` (`userid`,`name`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_lastaccess` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  `timeaccess` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-courseid` (`userid`,`courseid`),
  KEY `userid` (`userid`),
  KEY `courseid` (`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_password_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `hash` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scale` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `scale` LONGTEXT NOT NULL,
  `description` LONGTEXT NOT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scale_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `source` VARCHAR(255) NULL,
  `timemodified` INT NULL,
  `loggeduser` INT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `scale` LONGTEXT NOT NULL,
  `description` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `action` (`action`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_daily` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(20) NOT NULL DEFAULT 'activity',
  `stat1` INT NOT NULL DEFAULT 0,
  `stat2` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `timeend` (`timeend`),
  KEY `roleid` (`roleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_weekly` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(20) NOT NULL DEFAULT 'activity',
  `stat1` INT NOT NULL DEFAULT 0,
  `stat2` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `timeend` (`timeend`),
  KEY `roleid` (`roleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_monthly` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(20) NOT NULL DEFAULT 'activity',
  `stat1` INT NOT NULL DEFAULT 0,
  `stat2` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `timeend` (`timeend`),
  KEY `roleid` (`roleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_user_daily` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `statsreads` INT NOT NULL DEFAULT 0,
  `statswrites` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `userid` (`userid`),
  KEY `roleid` (`roleid`),
  KEY `timeend` (`timeend`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_user_weekly` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `statsreads` INT NOT NULL DEFAULT 0,
  `statswrites` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `userid` (`userid`),
  KEY `roleid` (`roleid`),
  KEY `timeend` (`timeend`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stats_user_monthly` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `statsreads` INT NOT NULL DEFAULT 0,
  `statswrites` INT NOT NULL DEFAULT 0,
  `stattype` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `userid` (`userid`),
  KEY `roleid` (`roleid`),
  KEY `timeend` (`timeend`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_post` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `module` VARCHAR(20) NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `moduleid` INT NOT NULL DEFAULT 0,
  `coursemoduleid` INT NOT NULL DEFAULT 0,
  `subject` VARCHAR(128) NOT NULL,
  `summary` LONGTEXT NULL,
  `content` LONGTEXT NULL,
  `uniquehash` VARCHAR(255) NOT NULL,
  `rating` INT NOT NULL DEFAULT 0,
  `format` INT NOT NULL DEFAULT 0,
  `summaryformat` INT NOT NULL DEFAULT 0,
  `attachment` VARCHAR(100) NULL,
  `publishstate` VARCHAR(20) NOT NULL DEFAULT 'draft',
  `lastmodified` INT NOT NULL DEFAULT 0,
  `created` INT NOT NULL DEFAULT 0,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id-userid` (`id`,`userid`),
  KEY `lastmodified` (`lastmodified`),
  KEY `module` (`module`),
  KEY `subject` (`subject`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `shortname` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `archetype` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sortorder` (`sortorder`),
  UNIQUE KEY `shortname` (`shortname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_context` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextlevel` INT NOT NULL DEFAULT 0,
  `instanceid` INT NOT NULL DEFAULT 0,
  `path` VARCHAR(255) NULL,
  `depth` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contextlevel-instanceid` (`contextlevel`,`instanceid`),
  KEY `instanceid` (`instanceid`),
  KEY `path` (`path`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_context_temp` (
  `id` INT NOT NULL,
  `path` VARCHAR(255) NOT NULL,
  `depth` INT NOT NULL,
  `locked` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_capabilities` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `captype` VARCHAR(50) NOT NULL,
  `contextlevel` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NOT NULL,
  `riskbitmask` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_capabilities_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_allow_assign` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL DEFAULT 0,
  `allowassign` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-allowassign` (`roleid`,`allowassign`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_allow_override` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL DEFAULT 0,
  `allowoverride` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-allowoverride` (`roleid`,`allowoverride`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_allow_switch` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL,
  `allowswitch` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-allowoverride` (`roleid`,`allowswitch`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_allow_view` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL,
  `allowview` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-allowview` (`roleid`,`allowview`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_assignments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL DEFAULT 0,
  `contextid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `modifierid` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `sortorder` (`sortorder`),
  KEY `rolecontext` (`roleid`,`contextid`),
  KEY `usercontextrole` (`userid`,`contextid`,`roleid`),
  KEY `component-itemid-userid` (`component`,`itemid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_capabilities` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL DEFAULT 0,
  `roleid` INT NOT NULL DEFAULT 0,
  `capability` VARCHAR(255) NOT NULL,
  `permission` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `modifierid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-contextid-capability` (`roleid`,`contextid`,`capability`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_names` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL DEFAULT 0,
  `contextid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roleid-contextid` (`roleid`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_role_context_levels` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `roleid` INT NOT NULL,
  `contextlevel` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_role_context_levels_contextlevel_roleid` (`contextlevel`,`roleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_info_field` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(255) NOT NULL DEFAULT 'shortname',
  `name` LONGTEXT NOT NULL,
  `datatype` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `categoryid` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `required` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 0,
  `forceunique` INT NOT NULL DEFAULT 0,
  `signup` INT NOT NULL DEFAULT 0,
  `defaultdata` LONGTEXT NULL,
  `defaultdataformat` INT NOT NULL DEFAULT 0,
  `param1` LONGTEXT NULL,
  `param2` LONGTEXT NULL,
  `param3` LONGTEXT NULL,
  `param4` LONGTEXT NULL,
  `param5` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_info_category` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_info_data` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `fieldid` INT NOT NULL DEFAULT 0,
  `data` LONGTEXT NOT NULL,
  `dataformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userfieldidx` (`userid`,`fieldid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `contextid` INT NOT NULL DEFAULT 0,
  `info` LONGTEXT NOT NULL,
  `infoformat` INT NOT NULL DEFAULT 0,
  `stamp` VARCHAR(255) NOT NULL,
  `parent` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 999,
  `idnumber` VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  KEY `contextid` (`contextid`),
  UNIQUE KEY `contextidstamp` (`contextid`,`stamp`),
  UNIQUE KEY `contextididnumber` (`contextid`,`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `parent` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `questiontext` LONGTEXT NOT NULL,
  `questiontextformat` INT NOT NULL DEFAULT 0,
  `generalfeedback` LONGTEXT NOT NULL,
  `generalfeedbackformat` INT NOT NULL DEFAULT 0,
  `defaultmark` DECIMAL(12,7) NOT NULL DEFAULT 1,
  `penalty` DECIMAL(12,7) NOT NULL DEFAULT 0.3333333,
  `qtype` VARCHAR(20) NOT NULL,
  `length` INT NOT NULL DEFAULT 1,
  `stamp` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `createdby` INT NULL,
  `modifiedby` INT NULL,
  PRIMARY KEY (`id`),
  KEY `qtype` (`qtype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_bank_entries` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questioncategoryid` INT NOT NULL DEFAULT 0,
  `idnumber` VARCHAR(100) NULL,
  `ownerid` INT NULL,
  `nextversion` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categoryidnumber` (`questioncategoryid`,`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_versions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionbankentryid` INT NOT NULL DEFAULT 0,
  `version` INT NOT NULL DEFAULT 1,
  `questionid` INT NOT NULL DEFAULT 0,
  `status` VARCHAR(10) NOT NULL DEFAULT 'ready',
  PRIMARY KEY (`id`),
  UNIQUE KEY `questionbankentryid-version` (`questionbankentryid`,`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_references` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `usingcontextid` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `questionarea` VARCHAR(50) NULL,
  `itemid` INT NULL,
  `questionbankentryid` INT NOT NULL DEFAULT 0,
  `version` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `context-component-area-itemid` (`usingcontextid`,`component`,`questionarea`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_set_references` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `usingcontextid` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `questionarea` VARCHAR(50) NULL,
  `itemid` INT NULL,
  `questionscontextid` INT NOT NULL DEFAULT 0,
  `filtercondition` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `context-component-area-itemid` (`usingcontextid`,`component`,`questionarea`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_answers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `answer` LONGTEXT NOT NULL,
  `answerformat` INT NOT NULL DEFAULT 0,
  `fraction` DECIMAL(12,7) NOT NULL DEFAULT 0,
  `feedback` LONGTEXT NOT NULL,
  `feedbackformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_hints` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL,
  `hint` LONGTEXT NOT NULL,
  `hintformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NULL,
  `clearwrong` INT NULL,
  `options` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_usages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `preferredbehaviour` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_attempts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionusageid` INT NOT NULL,
  `slot` INT NOT NULL,
  `behaviour` VARCHAR(32) NOT NULL,
  `questionid` INT NOT NULL,
  `variant` INT NOT NULL DEFAULT 1,
  `maxmark` DECIMAL(12,7) NOT NULL,
  `minfraction` DECIMAL(12,7) NOT NULL,
  `maxfraction` DECIMAL(12,7) NOT NULL DEFAULT 1,
  `flagged` INT NOT NULL DEFAULT 0,
  `questionsummary` LONGTEXT NULL,
  `rightanswer` LONGTEXT NULL,
  `responsesummary` LONGTEXT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `questionusageid-slot` (`questionusageid`,`slot`),
  KEY `behaviour` (`behaviour`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_attempt_steps` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionattemptid` INT NOT NULL,
  `sequencenumber` INT NOT NULL,
  `state` VARCHAR(13) NOT NULL,
  `fraction` DECIMAL(12,7) NULL,
  `timecreated` INT NOT NULL,
  `userid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `questionattemptid-sequencenumber` (`questionattemptid`,`sequencenumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_attempt_step_data` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `attemptstepid` INT NOT NULL,
  `name` VARCHAR(32) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_statistics` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `hashcode` VARCHAR(40) NOT NULL,
  `timemodified` INT NOT NULL,
  `questionid` INT NOT NULL,
  `slot` INT NULL,
  `subquestion` INT NOT NULL,
  `variant` INT NULL,
  `s` INT NOT NULL DEFAULT 0,
  `effectiveweight` DECIMAL(15,5) NULL,
  `negcovar` INT NOT NULL DEFAULT 0,
  `discriminationindex` DECIMAL(15,5) NULL,
  `discriminativeefficiency` DECIMAL(15,5) NULL,
  `sd` DECIMAL(15,10) NULL,
  `facility` DECIMAL(15,10) NULL,
  `subquestions` LONGTEXT NULL,
  `maxmark` DECIMAL(12,7) NULL,
  `positions` LONGTEXT NULL,
  `randomguessscore` DECIMAL(12,7) NULL,
  PRIMARY KEY (`id`),
  KEY `hashcode` (`hashcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_response_analysis` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `hashcode` VARCHAR(40) NOT NULL,
  `whichtries` VARCHAR(255) NOT NULL,
  `timemodified` INT NOT NULL,
  `questionid` INT NOT NULL,
  `variant` INT NULL,
  `subqid` VARCHAR(100) NOT NULL,
  `aid` VARCHAR(100) NULL,
  `response` LONGTEXT NULL,
  `credit` DECIMAL(15,5) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `hashcode` (`hashcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_response_count` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `analysisid` INT NOT NULL,
  `try` INT NOT NULL,
  `rcount` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_application` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `display_name` VARCHAR(50) NOT NULL,
  `xmlrpc_server_url` VARCHAR(255) NOT NULL,
  `sso_land_url` VARCHAR(255) NOT NULL,
  `sso_jump_url` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_host` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `deleted` INT NOT NULL DEFAULT 0,
  `wwwroot` VARCHAR(255) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `name` VARCHAR(80) NOT NULL,
  `public_key` LONGTEXT NOT NULL,
  `public_key_expires` INT NOT NULL DEFAULT 0,
  `transport` INT NOT NULL DEFAULT 0,
  `portno` INT NOT NULL DEFAULT 0,
  `last_connect_time` INT NOT NULL DEFAULT 0,
  `last_log_id` INT NOT NULL DEFAULT 0,
  `force_theme` INT NOT NULL DEFAULT 0,
  `theme` VARCHAR(100) NULL,
  `applicationid` INT NOT NULL DEFAULT 1,
  `sslverification` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `last_log_id` (`last_log_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_host2service` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `hostid` INT NOT NULL DEFAULT 0,
  `serviceid` INT NOT NULL DEFAULT 0,
  `publish` INT NOT NULL DEFAULT 0,
  `subscribe` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hostid_serviceid` (`hostid`,`serviceid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `hostid` INT NOT NULL DEFAULT 0,
  `remoteid` INT NOT NULL DEFAULT 0,
  `time` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `ip` VARCHAR(45) NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `coursename` VARCHAR(40) NOT NULL,
  `module` VARCHAR(20) NOT NULL,
  `cmid` INT NOT NULL DEFAULT 0,
  `action` VARCHAR(40) NOT NULL,
  `url` VARCHAR(100) NOT NULL,
  `info` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `hostid_userid_course` (`hostid`,`userid`,`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_rpc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `functionname` VARCHAR(40) NOT NULL,
  `xmlrpcpath` VARCHAR(80) NOT NULL,
  `plugintype` VARCHAR(20) NOT NULL,
  `pluginname` VARCHAR(20) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `help` LONGTEXT NOT NULL,
  `profile` LONGTEXT NOT NULL,
  `filename` VARCHAR(100) NOT NULL,
  `classname` VARCHAR(150) NULL,
  `static` INT NULL,
  PRIMARY KEY (`id`),
  KEY `enabled_xmlrpcpath` (`enabled`,`xmlrpcpath`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_remote_rpc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `functionname` VARCHAR(40) NOT NULL,
  `xmlrpcpath` VARCHAR(80) NOT NULL,
  `plugintype` VARCHAR(20) NOT NULL,
  `pluginname` VARCHAR(20) NOT NULL,
  `enabled` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_service` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(40) NOT NULL,
  `description` VARCHAR(40) NOT NULL,
  `apiversion` VARCHAR(10) NOT NULL,
  `offer` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_service2rpc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `serviceid` INT NOT NULL DEFAULT 0,
  `rpcid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rpcid_serviceid` (`rpcid`,`serviceid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_remote_service2rpc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `serviceid` INT NOT NULL DEFAULT 0,
  `rpcid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rpcid_serviceid` (`rpcid`,`serviceid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_session` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `username` VARCHAR(100) NOT NULL,
  `token` VARCHAR(40) NOT NULL,
  `mnethostid` INT NOT NULL DEFAULT 0,
  `useragent` VARCHAR(40) NOT NULL,
  `confirm_timeout` INT NOT NULL DEFAULT 0,
  `session_id` VARCHAR(40) NOT NULL,
  `expires` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_mnet_sso_access_control` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `mnet_host_id` INT NOT NULL DEFAULT 0,
  `accessctrl` VARCHAR(20) NOT NULL DEFAULT 'allow',
  PRIMARY KEY (`id`),
  UNIQUE KEY `mnethostid_username` (`mnet_host_id`,`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_events_queue` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `eventdata` LONGTEXT NOT NULL,
  `stackdump` LONGTEXT NULL,
  `userid` INT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_events_handlers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `eventname` VARCHAR(166) NOT NULL,
  `component` VARCHAR(166) NOT NULL,
  `handlerfile` VARCHAR(255) NOT NULL,
  `handlerfunction` LONGTEXT NULL,
  `schedule` VARCHAR(255) NULL,
  `status` INT NOT NULL DEFAULT 0,
  `internal` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `eventname-component` (`eventname`,`component`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_events_queue_handlers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `queuedeventid` INT NOT NULL,
  `handlerid` INT NOT NULL,
  `status` INT NULL,
  `errormessage` LONGTEXT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_outcomes` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NULL,
  `shortname` VARCHAR(255) NOT NULL,
  `fullname` LONGTEXT NOT NULL,
  `scaleid` INT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `timecreated` INT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_grade_outcomes_courseid_shortname` (`courseid`,`shortname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_outcomes_courses` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `outcomeid` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_grade_outcomes_courses_courseid_outcomeid` (`courseid`,`outcomeid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_outcomes_modules` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `outcomecourseid` INT NOT NULL,
  `cmid` INT NOT NULL,
  `usercreated` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `outcomecourseid-cmid` (`outcomecourseid`,`cmid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `parent` INT NULL,
  `depth` INT NOT NULL DEFAULT 0,
  `path` VARCHAR(255) NULL,
  `fullname` VARCHAR(255) NOT NULL,
  `aggregation` INT NOT NULL DEFAULT 0,
  `keephigh` INT NOT NULL DEFAULT 0,
  `droplow` INT NOT NULL DEFAULT 0,
  `aggregateonlygraded` INT NOT NULL DEFAULT 0,
  `aggregateoutcomes` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `hidden` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_items` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NULL,
  `categoryid` INT NULL,
  `itemname` VARCHAR(1333) NULL,
  `itemtype` VARCHAR(30) NOT NULL,
  `itemmodule` VARCHAR(30) NULL,
  `iteminstance` INT NULL,
  `itemnumber` INT NULL,
  `iteminfo` LONGTEXT NULL,
  `idnumber` VARCHAR(255) NULL,
  `calculation` LONGTEXT NULL,
  `gradetype` INT NOT NULL DEFAULT 1,
  `grademax` DECIMAL(10,5) NOT NULL DEFAULT 100,
  `grademin` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `scaleid` INT NULL,
  `outcomeid` INT NULL,
  `gradepass` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `multfactor` DECIMAL(10,5) NOT NULL DEFAULT 1.0,
  `plusfactor` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `aggregationcoef` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `aggregationcoef2` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `display` INT NOT NULL DEFAULT 0,
  `decimals` INT NULL,
  `hidden` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `locktime` INT NOT NULL DEFAULT 0,
  `needsupdate` INT NOT NULL DEFAULT 0,
  `weightoverride` INT NOT NULL DEFAULT 0,
  `timecreated` INT NULL,
  `timemodified` INT NULL,
  PRIMARY KEY (`id`),
  KEY `locked-locktime` (`locked`,`locktime`),
  KEY `itemtype-needsupdate` (`itemtype`,`needsupdate`),
  KEY `gradetype` (`gradetype`),
  KEY `idnumber-courseid` (`idnumber`,`courseid`),
  KEY `itemtype-mod-inst-course` (`itemtype`,`itemmodule`,`iteminstance`,`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `itemid` INT NOT NULL,
  `userid` INT NOT NULL,
  `rawgrade` DECIMAL(10,5) NULL,
  `rawgrademax` DECIMAL(10,5) NOT NULL DEFAULT 100,
  `rawgrademin` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `rawscaleid` INT NULL,
  `usermodified` INT NULL,
  `finalgrade` DECIMAL(10,5) NULL,
  `hidden` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `locktime` INT NOT NULL DEFAULT 0,
  `exported` INT NOT NULL DEFAULT 0,
  `overridden` INT NOT NULL DEFAULT 0,
  `excluded` INT NOT NULL DEFAULT 0,
  `feedback` LONGTEXT NULL,
  `feedbackformat` INT NOT NULL DEFAULT 0,
  `information` LONGTEXT NULL,
  `informationformat` INT NOT NULL DEFAULT 0,
  `timecreated` INT NULL,
  `timemodified` INT NULL,
  `aggregationstatus` VARCHAR(10) NOT NULL DEFAULT 'unknown',
  `aggregationweight` DECIMAL(10,5) NULL,
  `deductedmark` DECIMAL(10,5) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_grade_grades_userid_itemid` (`userid`,`itemid`),
  KEY `locked-locktime` (`locked`,`locktime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_outcomes_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `source` VARCHAR(255) NULL,
  `timemodified` INT NULL,
  `loggeduser` INT NULL,
  `courseid` INT NULL,
  `shortname` VARCHAR(255) NOT NULL,
  `fullname` LONGTEXT NOT NULL,
  `scaleid` INT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `action` (`action`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_categories_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `source` VARCHAR(255) NULL,
  `timemodified` INT NULL,
  `loggeduser` INT NULL,
  `courseid` INT NOT NULL,
  `parent` INT NULL,
  `depth` INT NOT NULL DEFAULT 0,
  `path` VARCHAR(255) NULL,
  `fullname` VARCHAR(255) NOT NULL,
  `aggregation` INT NOT NULL DEFAULT 0,
  `keephigh` INT NOT NULL DEFAULT 0,
  `droplow` INT NOT NULL DEFAULT 0,
  `aggregateonlygraded` INT NOT NULL DEFAULT 0,
  `aggregateoutcomes` INT NOT NULL DEFAULT 0,
  `aggregatesubcats` INT NOT NULL DEFAULT 0,
  `hidden` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `action` (`action`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_items_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `source` VARCHAR(255) NULL,
  `timemodified` INT NULL,
  `loggeduser` INT NULL,
  `courseid` INT NULL,
  `categoryid` INT NULL,
  `itemname` VARCHAR(1333) NULL,
  `itemtype` VARCHAR(30) NOT NULL,
  `itemmodule` VARCHAR(30) NULL,
  `iteminstance` INT NULL,
  `itemnumber` INT NULL,
  `iteminfo` LONGTEXT NULL,
  `idnumber` VARCHAR(255) NULL,
  `calculation` LONGTEXT NULL,
  `gradetype` INT NOT NULL DEFAULT 1,
  `grademax` DECIMAL(10,5) NOT NULL DEFAULT 100,
  `grademin` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `scaleid` INT NULL,
  `outcomeid` INT NULL,
  `gradepass` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `multfactor` DECIMAL(10,5) NOT NULL DEFAULT 1.0,
  `plusfactor` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `aggregationcoef` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `aggregationcoef2` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  `hidden` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `locktime` INT NOT NULL DEFAULT 0,
  `needsupdate` INT NOT NULL DEFAULT 0,
  `display` INT NOT NULL DEFAULT 0,
  `decimals` INT NULL,
  `weightoverride` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `action` (`action`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_grades_history` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `action` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `source` VARCHAR(255) NULL,
  `timemodified` INT NULL,
  `loggeduser` INT NULL,
  `itemid` INT NOT NULL,
  `userid` INT NOT NULL,
  `rawgrade` DECIMAL(10,5) NULL,
  `rawgrademax` DECIMAL(10,5) NOT NULL DEFAULT 100,
  `rawgrademin` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `rawscaleid` INT NULL,
  `usermodified` INT NULL,
  `finalgrade` DECIMAL(10,5) NULL,
  `hidden` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `locktime` INT NOT NULL DEFAULT 0,
  `exported` INT NOT NULL DEFAULT 0,
  `overridden` INT NOT NULL DEFAULT 0,
  `excluded` INT NOT NULL DEFAULT 0,
  `feedback` LONGTEXT NULL,
  `feedbackformat` INT NOT NULL DEFAULT 0,
  `information` LONGTEXT NULL,
  `informationformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `action` (`action`),
  KEY `timemodified` (`timemodified`),
  KEY `userid-itemid-timemodified` (`userid`,`itemid`,`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_import_newitem` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `itemname` VARCHAR(255) NOT NULL,
  `importcode` INT NOT NULL,
  `importer` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_import_values` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `itemid` INT NULL,
  `newgradeitem` INT NULL,
  `userid` INT NOT NULL,
  `finalgrade` DECIMAL(10,5) NULL,
  `feedback` LONGTEXT NULL,
  `importcode` INT NOT NULL,
  `importer` INT NULL,
  `importonlyfeedback` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tag_coll` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NULL,
  `isdefault` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `searchable` INT NOT NULL DEFAULT 1,
  `customurl` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tag_area` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `itemtype` VARCHAR(100) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `tagcollid` INT NOT NULL,
  `callback` VARCHAR(100) NULL,
  `callbackfile` VARCHAR(100) NULL,
  `showstandard` INT NOT NULL DEFAULT 0,
  `multiplecontexts` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `compitemtype` (`component`,`itemtype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tag` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `tagcollid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `rawname` VARCHAR(255) NOT NULL,
  `isstandard` INT NOT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `flag` INT NULL DEFAULT 0,
  `timemodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tagcollname` (`tagcollid`,`name`),
  KEY `tagcolltype` (`tagcollid`,`isstandard`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tag_correlation` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `tagid` INT NOT NULL,
  `correlatedtags` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tag_instance` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `tagid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `itemtype` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL,
  `contextid` INT NULL,
  `tiuserid` INT NOT NULL DEFAULT 0,
  `ordering` INT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `taggeditem` (`component`,`itemtype`,`itemid`,`contextid`,`tiuserid`,`tagid`),
  KEY `taglookup` (`itemtype`,`component`,`tagid`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_groups` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `idnumber` VARCHAR(100) NOT NULL,
  `name` VARCHAR(254) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `enrolmentkey` VARCHAR(50) NULL,
  `picture` INT NOT NULL DEFAULT 0,
  `visibility` INT NOT NULL DEFAULT 0,
  `participation` INT NOT NULL DEFAULT 1,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idnumber` (`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_groupings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `idnumber` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `configdata` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idnumber` (`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_groups_members` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `groupid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timeadded` INT NOT NULL DEFAULT 0,
  `component` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_groups_members_userid_groupid` (`userid`,`groupid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_groupings_groups` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `groupingid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `timeadded` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_cohort` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `name` VARCHAR(254) NOT NULL,
  `idnumber` VARCHAR(100) NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  `component` VARCHAR(100) NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `theme` VARCHAR(50) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_cohort_members` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `cohortid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timeadded` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cohortid-userid` (`cohortid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_private_key` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `script` VARCHAR(128) NOT NULL,
  `value` VARCHAR(128) NOT NULL,
  `userid` INT NOT NULL,
  `instance` INT NULL,
  `iprestriction` VARCHAR(255) NULL,
  `validuntil` INT NULL,
  `timecreated` INT NULL,
  PRIMARY KEY (`id`),
  KEY `script-value` (`script`,`value`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_letters` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `lowerboundary` DECIMAL(10,5) NOT NULL,
  `letter` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contextid-lowerboundary-letter` (`contextid`,`lowerboundary`,`letter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_cache_flags` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `flagtype` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  `value` LONGTEXT NOT NULL,
  `expiry` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `flagtype` (`flagtype`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grade_settings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courseid-name` (`courseid`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_portfolio_instance` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `plugin` VARCHAR(50) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_portfolio_instance_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `instance` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_portfolio_instance_user` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `instance` INT NOT NULL,
  `userid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_portfolio_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `time` INT NOT NULL,
  `portfolio` INT NOT NULL,
  `caller_class` VARCHAR(150) NOT NULL,
  `caller_file` VARCHAR(255) NOT NULL,
  `caller_component` VARCHAR(255) NULL,
  `caller_sha1` VARCHAR(255) NOT NULL,
  `tempdataid` INT NOT NULL DEFAULT 0,
  `returnurl` VARCHAR(255) NOT NULL,
  `continueurl` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_portfolio_tempdata` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `data` LONGTEXT NULL,
  `expirytime` INT NOT NULL,
  `userid` INT NOT NULL,
  `instance` INT NULL DEFAULT 0,
  `queued` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_providers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `component` VARCHAR(200) NOT NULL,
  `capability` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `componentname` (`component`,`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_processors` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(166) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_files` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contenthash` VARCHAR(40) NOT NULL,
  `pathnamehash` VARCHAR(40) NOT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `filearea` VARCHAR(50) NOT NULL,
  `itemid` INT NOT NULL,
  `filepath` VARCHAR(255) NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `userid` INT NULL,
  `filesize` INT NOT NULL,
  `mimetype` VARCHAR(100) NULL,
  `status` INT NOT NULL DEFAULT 0,
  `source` LONGTEXT NULL,
  `author` VARCHAR(255) NULL,
  `license` VARCHAR(255) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `referencefileid` INT NULL,
  PRIMARY KEY (`id`),
  KEY `component-filearea-contextid-itemid` (`component`,`filearea`,`contextid`,`itemid`),
  KEY `contenthash` (`contenthash`),
  UNIQUE KEY `pathnamehash` (`pathnamehash`),
  KEY `license` (`license`),
  KEY `filename` (`filename`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_files_reference` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `repositoryid` INT NOT NULL,
  `lastsync` INT NULL,
  `reference` LONGTEXT NULL,
  `referencehash` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_external_file` (`referencehash`,`repositoryid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_file_conversion` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `usermodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `sourcefileid` INT NOT NULL,
  `targetformat` VARCHAR(100) NOT NULL,
  `status` INT NULL DEFAULT 0,
  `statusmessage` LONGTEXT NULL,
  `converter` VARCHAR(255) NULL,
  `destfileid` INT NULL,
  `data` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_repository` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` VARCHAR(255) NOT NULL,
  `visible` INT NULL DEFAULT 1,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_repository_instances` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `typeid` INT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `contextid` INT NOT NULL,
  `username` VARCHAR(255) NULL,
  `password` VARCHAR(255) NULL,
  `timecreated` INT NULL,
  `timemodified` INT NULL,
  `readonly` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_repository_instance_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `instanceid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_backup_courses` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  `laststarttime` INT NOT NULL DEFAULT 0,
  `lastendtime` INT NOT NULL DEFAULT 0,
  `laststatus` VARCHAR(1) NOT NULL DEFAULT '5',
  `nextstarttime` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_backup_courses_courseid` (`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(40) NOT NULL,
  `cron` INT NOT NULL DEFAULT 0,
  `lastcron` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block_instances` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `blockname` VARCHAR(40) NOT NULL,
  `parentcontextid` INT NOT NULL,
  `showinsubcontexts` INT NOT NULL,
  `requiredbytheme` INT NOT NULL DEFAULT 0,
  `pagetypepattern` VARCHAR(64) NOT NULL,
  `subpagepattern` VARCHAR(16) NULL,
  `defaultregion` VARCHAR(16) NOT NULL,
  `defaultweight` INT NOT NULL,
  `configdata` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `parentcontextid-showinsubcontexts-pagetypepattern-subpagepattern` (`parentcontextid`,`showinsubcontexts`,`pagetypepattern`,`subpagepattern`),
  KEY `timemodified` (`timemodified`),
  KEY `blocknameindex` (`blockname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_block_positions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `blockinstanceid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `pagetype` VARCHAR(64) NOT NULL,
  `subpage` VARCHAR(16) NOT NULL,
  `visible` INT NOT NULL,
  `region` VARCHAR(16) NOT NULL,
  `weight` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blockinstanceid-contextid-pagetype-subpage` (`blockinstanceid`,`contextid`,`pagetype`,`subpage`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_comments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(255) NULL,
  `commentarea` VARCHAR(255) NOT NULL,
  `itemid` INT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `format` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ix_concomitem` (`contextid`,`commentarea`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_external_services` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `enabled` INT NOT NULL,
  `requiredcapability` VARCHAR(150) NULL,
  `restrictedusers` INT NOT NULL,
  `component` VARCHAR(100) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `shortname` VARCHAR(255) NULL,
  `downloadfiles` INT NOT NULL DEFAULT 0,
  `uploadfiles` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_external_functions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `classname` VARCHAR(100) NOT NULL,
  `methodname` VARCHAR(100) NOT NULL,
  `classpath` VARCHAR(255) NULL,
  `component` VARCHAR(100) NOT NULL,
  `capabilities` VARCHAR(255) NULL,
  `services` VARCHAR(1333) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_external_services_functions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `externalserviceid` INT NOT NULL,
  `functionname` VARCHAR(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_external_services_users` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `externalserviceid` INT NOT NULL,
  `userid` INT NOT NULL,
  `iprestriction` VARCHAR(255) NULL,
  `validuntil` INT NULL,
  `timecreated` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_external_tokens` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `privatetoken` VARCHAR(64) NULL,
  `tokentype` INT NOT NULL,
  `userid` INT NOT NULL,
  `externalserviceid` INT NOT NULL,
  `sid` VARCHAR(128) NULL,
  `contextid` INT NOT NULL,
  `creatorid` INT NOT NULL DEFAULT 1,
  `iprestriction` VARCHAR(255) NULL,
  `validuntil` INT NULL,
  `timecreated` INT NOT NULL,
  `lastaccess` INT NULL,
  `name` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  KEY `token` (`token`),
  KEY `sid` (`sid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_blog_association` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `blogid` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_blog_external` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `url` LONGTEXT NOT NULL,
  `filtertags` VARCHAR(255) NULL,
  `failedlastsync` INT NOT NULL DEFAULT 0,
  `timemodified` INT NULL,
  `timefetched` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_rating` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `ratingarea` VARCHAR(50) NOT NULL,
  `itemid` INT NOT NULL,
  `scaleid` INT NOT NULL,
  `rating` INT NOT NULL,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `uniqueuserrating` (`component`,`ratingarea`,`contextid`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_license` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(255) NULL,
  `fullname` LONGTEXT NULL,
  `source` VARCHAR(255) NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `version` INT NOT NULL DEFAULT 0,
  `custom` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_registration_hubs` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `hubname` VARCHAR(255) NOT NULL,
  `huburl` VARCHAR(255) NOT NULL,
  `confirmed` INT NOT NULL DEFAULT 0,
  `secret` VARCHAR(255) NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_backup_controllers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `backupid` VARCHAR(32) NOT NULL,
  `operation` VARCHAR(20) NOT NULL DEFAULT 'backup',
  `type` VARCHAR(10) NOT NULL,
  `itemid` INT NOT NULL,
  `format` VARCHAR(20) NOT NULL,
  `interactive` INT NOT NULL,
  `purpose` INT NOT NULL,
  `userid` INT NOT NULL,
  `status` INT NOT NULL,
  `execution` INT NOT NULL,
  `executiontime` INT NOT NULL,
  `checksum` VARCHAR(32) NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `progress` DECIMAL(15,14) NOT NULL DEFAULT 0,
  `controller` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_backup_controllers_backupid` (`backupid`),
  KEY `typeitem_ix` (`type`,`itemid`),
  KEY `useritem_ix` (`userid`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_backup_logs` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `backupid` VARCHAR(32) NOT NULL,
  `loglevel` INT NOT NULL,
  `message` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `backupid-id` (`backupid`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_profiling` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `runid` VARCHAR(32) NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `data` LONGTEXT NOT NULL,
  `totalexecutiontime` INT NOT NULL,
  `totalcputime` INT NOT NULL,
  `totalcalls` INT NOT NULL,
  `totalmemory` INT NOT NULL,
  `runreference` INT NOT NULL DEFAULT 0,
  `runcomment` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_profiling_runid` (`runid`),
  KEY `url_runreference_ix` (`url`,`runreference`),
  KEY `timecreated_runreference_ix` (`timecreated`,`runreference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_published` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `huburl` VARCHAR(255) NULL,
  `courseid` INT NOT NULL,
  `timepublished` INT NOT NULL,
  `enrollable` INT NOT NULL DEFAULT 1,
  `hubcourseid` INT NOT NULL,
  `status` INT NULL DEFAULT 0,
  `timechecked` INT NULL,
  PRIMARY KEY (`id`),
  KEY `hubcourseid` (`hubcourseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grading_areas` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `areaname` VARCHAR(100) NOT NULL,
  `activemethod` VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_grading_areas_contextid_component_areaname` (`contextid`,`component`,`areaname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grading_definitions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `areaid` INT NOT NULL,
  `method` VARCHAR(100) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `copiedfromid` INT NULL,
  `timecreated` INT NOT NULL,
  `usercreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `timecopied` INT NULL DEFAULT 0,
  `options` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_grading_definitions_areaid_method` (`areaid`,`method`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_grading_instances` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `definitionid` INT NOT NULL,
  `raterid` INT NOT NULL,
  `itemid` INT NULL,
  `rawgrade` DECIMAL(10,5) NULL,
  `status` INT NOT NULL DEFAULT 0,
  `feedback` LONGTEXT NULL,
  `feedbackformat` INT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_event_subscriptions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `categoryid` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `eventtype` VARCHAR(20) NOT NULL,
  `pollinterval` INT NOT NULL DEFAULT 0,
  `lastupdated` INT NULL,
  `name` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `description` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `usercreated` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `issuername` VARCHAR(1333) NOT NULL,
  `issuerurl` VARCHAR(255) NOT NULL,
  `issuercontact` VARCHAR(255) NULL,
  `expiredate` INT NULL,
  `expireperiod` INT NULL,
  `type` INT NOT NULL DEFAULT 1,
  `courseid` INT NULL,
  `message` LONGTEXT NOT NULL,
  `messagesubject` LONGTEXT NOT NULL,
  `attachment` INT NOT NULL DEFAULT 1,
  `notification` INT NOT NULL DEFAULT 1,
  `status` INT NOT NULL DEFAULT 0,
  `nextcron` INT NULL,
  `version` VARCHAR(255) NULL,
  `language` VARCHAR(255) NULL,
  `imagecaption` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_criteria` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL DEFAULT 0,
  `criteriatype` INT NULL,
  `method` INT NOT NULL DEFAULT 1,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `criteriatype` (`criteriatype`),
  UNIQUE KEY `badgecriteriatype` (`badgeid`,`criteriatype`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_criteria_param` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `critid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `value` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_issued` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `uniquehash` LONGTEXT NOT NULL,
  `dateissued` INT NOT NULL DEFAULT 0,
  `dateexpire` INT NULL,
  `visible` INT NOT NULL DEFAULT 0,
  `issuernotified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `badgeuser` (`badgeid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_criteria_met` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `issuedid` INT NULL,
  `critid` INT NOT NULL,
  `userid` INT NOT NULL,
  `datemet` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_endorsement` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL DEFAULT 0,
  `issuername` VARCHAR(255) NOT NULL,
  `issuerurl` VARCHAR(255) NOT NULL,
  `issueremail` VARCHAR(255) NOT NULL,
  `claimid` VARCHAR(255) NULL,
  `claimcomment` LONGTEXT NULL,
  `dateissued` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_manual_award` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL,
  `recipientid` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `issuerrole` INT NOT NULL,
  `datemet` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_backpack` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `email` VARCHAR(100) NOT NULL,
  `backpackuid` INT NOT NULL,
  `autosync` INT NOT NULL DEFAULT 0,
  `password` VARCHAR(50) NULL,
  `externalbackpackid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_badge_backpack_userid_externalbackpackid` (`userid`,`externalbackpackid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_backpack_oauth2` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `externalbackpackid` INT NOT NULL,
  `token` LONGTEXT NOT NULL,
  `refreshtoken` LONGTEXT NOT NULL,
  `expires` INT NULL,
  `scope` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_external` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `backpackid` INT NOT NULL,
  `collectionid` INT NOT NULL,
  `entityid` VARCHAR(255) NULL,
  `assertion` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_external_identifier` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `sitebackpackid` INT NOT NULL,
  `internalid` VARCHAR(128) NOT NULL,
  `externalid` VARCHAR(128) NOT NULL,
  `type` VARCHAR(16) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_badge_external_identifier_sitebackpackid_internalid_externalid_type` (`sitebackpackid`,`internalid`,`externalid`,`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_alignment` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL DEFAULT 0,
  `targetname` VARCHAR(255) NOT NULL,
  `targeturl` VARCHAR(255) NOT NULL,
  `targetdescription` LONGTEXT NULL,
  `targetframework` VARCHAR(255) NULL,
  `targetcode` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_related` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `badgeid` INT NOT NULL DEFAULT 0,
  `relatedbadgeid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_badge_related_badgeid_relatedbadgeid` (`badgeid`,`relatedbadgeid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_badge_external_backpack` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `backpackapiurl` VARCHAR(255) NOT NULL,
  `backpackweburl` VARCHAR(255) NOT NULL,
  `apiversion` VARCHAR(12) NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  `oauth2_issuerid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_badge_external_backpack_backpackapiurl` (`backpackapiurl`),
  UNIQUE KEY `uniq_badge_external_backpack_backpackweburl` (`backpackweburl`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_devices` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `appid` VARCHAR(128) NOT NULL,
  `name` VARCHAR(32) NOT NULL,
  `model` VARCHAR(32) NOT NULL,
  `platform` VARCHAR(32) NOT NULL,
  `version` VARCHAR(32) NOT NULL,
  `pushid` VARCHAR(255) NOT NULL,
  `uuid` VARCHAR(255) NOT NULL,
  `publickey` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_devices_pushid_userid` (`pushid`,`userid`),
  KEY `uuid-userid` (`uuid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_user_password_resets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `timerequested` INT NOT NULL,
  `timererequested` INT NOT NULL DEFAULT 0,
  `token` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lock_db` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `resourcekey` VARCHAR(255) NOT NULL,
  `expires` INT NULL,
  `owner` VARCHAR(36) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `resourcekey_uniq` (`resourcekey`),
  KEY `expires_idx` (`expires`),
  KEY `owner_idx` (`owner`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_task_scheduled` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `classname` VARCHAR(255) NOT NULL,
  `lastruntime` INT NULL,
  `nextruntime` INT NULL,
  `minute` VARCHAR(200) NOT NULL,
  `hour` VARCHAR(70) NOT NULL,
  `day` VARCHAR(90) NOT NULL,
  `month` VARCHAR(30) NOT NULL,
  `dayofweek` VARCHAR(25) NOT NULL,
  `faildelay` INT NULL,
  `customised` INT NOT NULL DEFAULT 0,
  `disabled` INT NOT NULL DEFAULT 0,
  `timestarted` INT NULL,
  `hostname` VARCHAR(255) NULL,
  `pid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classname_uniq` (`classname`),
  KEY `lastruntime_nextruntime` (`lastruntime`,`nextruntime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_task_adhoc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `classname` VARCHAR(255) NOT NULL,
  `nextruntime` INT NOT NULL,
  `faildelay` INT NULL,
  `customdata` LONGTEXT NULL,
  `userid` INT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timestarted` INT NULL,
  `hostname` VARCHAR(255) NULL,
  `pid` INT NULL,
  `attemptsavailable` INT NULL,
  `firststartingtime` INT NULL,
  `identityhash` VARCHAR(40) NULL,
  PRIMARY KEY (`id`),
  KEY `nextruntime_idx` (`nextruntime`),
  KEY `timestarted_idx` (`timestarted`),
  KEY `nextruntime_classname` (`nextruntime`,`classname`),
  UNIQUE KEY `identityhash_uix` (`identityhash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_task_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `classname` VARCHAR(255) NOT NULL,
  `userid` INT NOT NULL,
  `timestart` DECIMAL(20,10) NOT NULL,
  `timeend` DECIMAL(20,10) NOT NULL,
  `dbreads` INT NOT NULL,
  `dbwrites` INT NOT NULL,
  `result` INT NOT NULL,
  `output` LONGTEXT NOT NULL,
  `hostname` VARCHAR(255) NULL,
  `pid` INT NULL,
  PRIMARY KEY (`id`),
  KEY `classname` (`classname`),
  KEY `timestart` (`timestart`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_messageinbound_handlers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `classname` VARCHAR(255) NOT NULL,
  `defaultexpiration` INT NOT NULL DEFAULT 86400,
  `validateaddress` INT NOT NULL DEFAULT 1,
  `enabled` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_messageinbound_handlers_classname` (`classname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_messageinbound_datakeys` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `handler` INT NOT NULL,
  `datavalue` INT NOT NULL,
  `datakey` VARCHAR(64) NULL,
  `timecreated` INT NOT NULL,
  `expires` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_messageinbound_datakeys_handler_datavalue` (`handler`,`datavalue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_messageinbound_messagelist` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `messageid` LONGTEXT NOT NULL,
  `userid` INT NOT NULL,
  `address` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(100) NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `idnumber` VARCHAR(100) NULL,
  `competencyframeworkid` INT NOT NULL,
  `parentid` INT NOT NULL DEFAULT 0,
  `path` VARCHAR(255) NOT NULL,
  `sortorder` INT NOT NULL,
  `ruletype` VARCHAR(100) NULL,
  `ruleoutcome` INT NOT NULL DEFAULT 0,
  `ruleconfig` LONGTEXT NULL,
  `scaleid` INT NULL,
  `scaleconfiguration` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idnumberframework` (`competencyframeworkid`,`idnumber`),
  KEY `ruleoutcome` (`ruleoutcome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_coursecompsetting` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `pushratingstouserplans` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_competency_coursecompsetting_courseid` (`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_framework` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(100) NULL,
  `contextid` INT NOT NULL,
  `idnumber` VARCHAR(100) NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `scaleid` BIGINT NULL,
  `scaleconfiguration` LONGTEXT NOT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  `taxonomies` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idnumber` (`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_coursecomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `ruleoutcome` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `sortorder` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseidruleoutcome` (`courseid`,`ruleoutcome`),
  UNIQUE KEY `courseidcompetencyid` (`courseid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_plan` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL,
  `templateid` INT NULL,
  `origtemplateid` INT NULL,
  `status` INT NOT NULL,
  `duedate` INT NULL DEFAULT 0,
  `reviewerid` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `useridstatus` (`userid`,`status`),
  KEY `templateid` (`templateid`),
  KEY `statusduedate` (`status`,`duedate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_template` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(100) NULL,
  `contextid` INT NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NOT NULL DEFAULT 0,
  `visible` INT NOT NULL DEFAULT 1,
  `duedate` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_templatecomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `templateid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `sortorder` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_templatecohort` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `templateid` INT NOT NULL,
  `cohortid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `templateid` (`templateid`),
  UNIQUE KEY `templatecohortids` (`templateid`,`cohortid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_relatedcomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `competencyid` INT NOT NULL,
  `relatedcompetencyid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_usercomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `status` INT NOT NULL DEFAULT 0,
  `reviewerid` INT NULL,
  `proficiency` INT NULL,
  `grade` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `useridcompetency` (`userid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_usercompcourse` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `courseid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `proficiency` INT NULL,
  `grade` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `useridcoursecomp` (`userid`,`courseid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_usercompplan` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `planid` INT NOT NULL,
  `proficiency` INT NULL,
  `grade` INT NULL,
  `sortorder` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usercompetencyplan` (`userid`,`competencyid`,`planid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_plancomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `planid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `sortorder` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `planidcompetencyid` (`planid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_evidence` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `usercompetencyid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `action` INT NOT NULL,
  `actionuserid` INT NULL,
  `descidentifier` VARCHAR(255) NOT NULL,
  `desccomponent` VARCHAR(255) NOT NULL,
  `desca` LONGTEXT NULL,
  `url` VARCHAR(255) NULL,
  `grade` INT NULL,
  `note` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `usercompetencyid` (`usercompetencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_userevidence` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `descriptionformat` INT NOT NULL,
  `url` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_userevidencecomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userevidenceid` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `userevidenceid` (`userevidenceid`),
  UNIQUE KEY `userevidencecompids` (`userevidenceid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_competency_modulecomp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `cmid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `competencyid` INT NOT NULL,
  `ruleoutcome` INT NOT NULL,
  `overridegrade` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `cmidruleoutcome` (`cmid`,`ruleoutcome`),
  UNIQUE KEY `cmidcompetencyid` (`cmid`,`competencyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_endpoint` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `url` LONGTEXT NOT NULL,
  `issuerid` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_issuer` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `image` LONGTEXT NOT NULL,
  `baseurl` LONGTEXT NOT NULL,
  `clientid` LONGTEXT NOT NULL,
  `clientsecret` LONGTEXT NOT NULL,
  `loginscopes` LONGTEXT NOT NULL,
  `loginscopesoffline` LONGTEXT NOT NULL,
  `loginparams` LONGTEXT NOT NULL,
  `loginparamsoffline` LONGTEXT NOT NULL,
  `alloweddomains` LONGTEXT NOT NULL,
  `scopessupported` LONGTEXT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `showonloginpage` INT NOT NULL DEFAULT 1,
  `basicauth` INT NOT NULL DEFAULT 0,
  `sortorder` INT NOT NULL,
  `requireconfirmation` INT NOT NULL DEFAULT 1,
  `servicetype` VARCHAR(255) NULL,
  `loginpagename` VARCHAR(255) NULL,
  `systememail` VARCHAR(100) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_system_account` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `refreshtoken` LONGTEXT NOT NULL,
  `grantedscopes` LONGTEXT NOT NULL,
  `email` LONGTEXT NULL,
  `username` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_system_account_issuerid` (`issuerid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_user_field_mapping` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timemodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `externalfield` VARCHAR(500) NOT NULL,
  `internalfield` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_user_field_mapping_issuerid_internalfield` (`issuerid`,`internalfield`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_completion_defaults` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL,
  `module` INT NOT NULL,
  `completion` INT NOT NULL DEFAULT 0,
  `completionview` INT NOT NULL DEFAULT 0,
  `completionusegrade` INT NOT NULL DEFAULT 0,
  `completionpassgrade` INT NOT NULL DEFAULT 0,
  `completionexpected` INT NOT NULL DEFAULT 0,
  `customrules` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coursemodule` (`course`,`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_models` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `trained` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NULL,
  `target` VARCHAR(255) NOT NULL,
  `indicators` LONGTEXT NOT NULL,
  `timesplitting` VARCHAR(255) NULL,
  `predictionsprocessor` VARCHAR(255) NULL,
  `version` INT NOT NULL,
  `contextids` LONGTEXT NULL,
  `timecreated` INT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `enabledandtrained` (`enabled`,`trained`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_models_log` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL,
  `version` INT NOT NULL,
  `evaluationmode` VARCHAR(50) NOT NULL,
  `target` VARCHAR(255) NOT NULL,
  `indicators` LONGTEXT NOT NULL,
  `timesplitting` VARCHAR(255) NULL,
  `score` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `info` LONGTEXT NULL,
  `dir` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  `usermodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_predictions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `sampleid` INT NOT NULL,
  `rangeindex` INT NOT NULL,
  `prediction` DECIMAL(10,2) NOT NULL,
  `predictionscore` DECIMAL(10,5) NOT NULL,
  `calculations` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timestart` INT NULL,
  `timeend` INT NULL,
  PRIMARY KEY (`id`),
  KEY `modelidandcontextid` (`modelid`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_train_samples` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL,
  `analysableid` INT NOT NULL,
  `timesplitting` VARCHAR(255) NOT NULL,
  `sampleids` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `modelidandanalysableidandtimesplitting` (`modelid`,`analysableid`,`timesplitting`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_predict_samples` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL,
  `analysableid` INT NOT NULL,
  `timesplitting` VARCHAR(255) NOT NULL,
  `rangeindex` INT NOT NULL,
  `sampleids` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `modelidandanalysableidandtimesplittingandrangeindex` (`modelid`,`analysableid`,`timesplitting`,`rangeindex`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_used_files` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL DEFAULT 0,
  `fileid` INT NOT NULL DEFAULT 0,
  `action` VARCHAR(50) NOT NULL,
  `time` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `modelidandactionandfileid` (`modelid`,`action`,`fileid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_indicator_calc` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `starttime` INT NOT NULL,
  `endtime` INT NOT NULL,
  `contextid` INT NOT NULL,
  `sampleorigin` VARCHAR(255) NOT NULL,
  `sampleid` INT NOT NULL,
  `indicator` VARCHAR(255) NOT NULL,
  `value` DECIMAL(10,2) NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `starttime-endtime-contextid` (`starttime`,`endtime`,`contextid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_prediction_actions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `predictionid` INT NOT NULL,
  `userid` INT NOT NULL,
  `actionname` VARCHAR(255) NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `predictionidanduseridandactionname` (`predictionid`,`userid`,`actionname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_access_token` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `token` LONGTEXT NOT NULL,
  `expires` INT NOT NULL,
  `scope` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_access_token_issuerid` (`issuerid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_analytics_used_analysables` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `modelid` INT NOT NULL,
  `action` VARCHAR(50) NOT NULL,
  `analysableid` INT NOT NULL,
  `firstanalysis` INT NOT NULL,
  `timeanalysed` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `modelid-action` (`modelid`,`action`),
  KEY `analysableid` (`analysableid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_search_index_requests` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `contextid` INT NOT NULL,
  `searcharea` VARCHAR(255) NOT NULL,
  `timerequested` INT NOT NULL,
  `partialarea` VARCHAR(255) NOT NULL,
  `partialtime` INT NOT NULL,
  `indexpriority` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `indexprioritytimerequested` (`indexpriority`,`timerequested`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_favourite` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `itemtype` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `userid` INT NOT NULL,
  `ordering` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniqueuserfavouriteitem` (`component`,`itemtype`,`itemid`,`contextid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_customfield_category` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `sortorder` INT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `area` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  `contextid` INT NULL,
  `shared` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `component_area_itemid` (`component`,`area`,`itemid`,`sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_customfield_field` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortname` VARCHAR(100) NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `type` VARCHAR(100) NOT NULL,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL,
  `sortorder` INT NULL,
  `categoryid` INT NULL,
  `configdata` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `categoryid_sortorder` (`categoryid`,`sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_customfield_data` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `fieldid` INT NOT NULL,
  `instanceid` INT NOT NULL,
  `intvalue` INT NULL,
  `decvalue` DECIMAL(15,5) NULL,
  `shortcharvalue` VARCHAR(255) NULL,
  `charvalue` VARCHAR(1333) NULL,
  `value` LONGTEXT NOT NULL,
  `valueformat` INT NOT NULL,
  `valuetrust` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `contextid` INT NULL,
  `component` VARCHAR(100) NOT NULL,
  `area` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `instanceid-fieldid-component-area-itemid` (`instanceid`,`fieldid`,`component`,`area`,`itemid`),
  KEY `fieldid-intvalue` (`fieldid`,`intvalue`),
  KEY `fieldid-shortcharvalue` (`fieldid`,`shortcharvalue`),
  KEY `fieldid-decvalue` (`fieldid`,`decvalue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_customfield_shared` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `categoryid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `area` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categoryid-component-area-itemid` (`categoryid`,`component`,`area`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5p_libraries` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `machinename` VARCHAR(255) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `majorversion` INT NOT NULL,
  `minorversion` INT NOT NULL,
  `patchversion` INT NOT NULL,
  `runnable` INT NOT NULL,
  `fullscreen` INT NOT NULL DEFAULT 0,
  `embedtypes` VARCHAR(255) NOT NULL,
  `preloadedjs` LONGTEXT NULL,
  `preloadedcss` LONGTEXT NULL,
  `droplibrarycss` LONGTEXT NULL,
  `semantics` LONGTEXT NULL,
  `addto` LONGTEXT NULL,
  `coremajor` INT NULL,
  `coreminor` INT NULL,
  `metadatasettings` LONGTEXT NULL,
  `tutorial` LONGTEXT NULL,
  `example` LONGTEXT NULL,
  `enabled` INT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `machinemajorminorpatch` (`machinename`,`majorversion`,`minorversion`,`patchversion`,`runnable`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5p_library_dependencies` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `libraryid` INT NOT NULL,
  `requiredlibraryid` INT NOT NULL,
  `dependencytype` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5p` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `jsoncontent` LONGTEXT NOT NULL,
  `mainlibraryid` INT NOT NULL,
  `displayoptions` INT NULL,
  `pathnamehash` VARCHAR(40) NOT NULL,
  `contenthash` VARCHAR(40) NOT NULL,
  `filtered` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `pathnamehash_idx` (`pathnamehash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5p_contents_libraries` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `h5pid` INT NOT NULL,
  `libraryid` INT NOT NULL,
  `dependencytype` VARCHAR(10) NOT NULL,
  `dropcss` INT NOT NULL,
  `weight` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5p_libraries_cachedassets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `libraryid` INT NOT NULL,
  `hash` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_contentbank_content` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `contenttype` VARCHAR(100) NOT NULL,
  `contextid` INT NOT NULL,
  `visibility` INT NOT NULL DEFAULT 1,
  `instanceid` INT NULL,
  `configdata` LONGTEXT NULL,
  `usercreated` INT NOT NULL,
  `usermodified` INT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `name` (`name`),
  KEY `instance` (`contextid`,`contenttype`,`instanceid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_payment_accounts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `idnumber` VARCHAR(100) NULL,
  `contextid` INT NOT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `archived` INT NOT NULL DEFAULT 0,
  `timecreated` INT NULL,
  `timemodified` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_payment_gateways` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `accountid` INT NOT NULL,
  `gateway` VARCHAR(100) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `config` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_payments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `paymentarea` VARCHAR(50) NOT NULL,
  `itemid` INT NOT NULL,
  `userid` INT NOT NULL,
  `amount` VARCHAR(20) NOT NULL,
  `currency` VARCHAR(3) NOT NULL,
  `accountid` INT NOT NULL,
  `gateway` VARCHAR(100) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `gateway` (`gateway`),
  KEY `component-paymentarea-itemid` (`component`,`paymentarea`,`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_infected_files` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `filename` LONGTEXT NOT NULL,
  `quarantinedfile` LONGTEXT NULL,
  `userid` INT NOT NULL,
  `reason` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_refresh_token` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `userid` INT NOT NULL,
  `issuerid` INT NOT NULL,
  `token` LONGTEXT NOT NULL,
  `scopehash` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `userid-issuerid-scopehash` (`userid`,`issuerid`,`scopehash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_report` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NULL,
  `source` VARCHAR(255) NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `uniquerows` INT NOT NULL DEFAULT 0,
  `conditiondata` LONGTEXT NULL,
  `settingsdata` LONGTEXT NULL,
  `contextid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `area` VARCHAR(100) NOT NULL,
  `itemid` INT NOT NULL DEFAULT 0,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_column` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `reportid` INT NOT NULL DEFAULT 0,
  `uniqueidentifier` VARCHAR(255) NOT NULL,
  `aggregation` VARCHAR(32) NULL,
  `heading` VARCHAR(255) NULL,
  `columnorder` INT NOT NULL,
  `sortenabled` INT NOT NULL DEFAULT 0,
  `sortdirection` INT NOT NULL,
  `sortorder` INT NULL,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_filter` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `reportid` INT NOT NULL DEFAULT 0,
  `uniqueidentifier` VARCHAR(255) NOT NULL,
  `heading` VARCHAR(255) NULL,
  `iscondition` INT NOT NULL DEFAULT 0,
  `filterorder` INT NOT NULL,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report-filter` (`reportid`,`uniqueidentifier`,`iscondition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_user_filter` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `reportid` INT NOT NULL DEFAULT 0,
  `filterdata` LONGTEXT NOT NULL,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `report-user` (`reportid`,`usercreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_audience` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `reportid` INT NOT NULL,
  `heading` VARCHAR(255) NULL,
  `classname` VARCHAR(255) NOT NULL,
  `configdata` LONGTEXT NOT NULL,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_reportbuilder_schedule` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `reportid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `audiences` LONGTEXT NULL,
  `classname` VARCHAR(255) NOT NULL,
  `configdata` LONGTEXT NOT NULL,
  `format` VARCHAR(255) NOT NULL,
  `userviewas` INT NOT NULL DEFAULT 0,
  `timescheduled` INT NOT NULL DEFAULT 0,
  `recurrence` INT NOT NULL DEFAULT 0,
  `timelastsent` INT NOT NULL DEFAULT 0,
  `timenextsend` INT NOT NULL DEFAULT 0,
  `usercreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `comments` LONGTEXT NULL,
  `site` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NULL,
  `moodleversion` VARCHAR(20) NOT NULL,
  `moodlerelease` VARCHAR(255) NOT NULL,
  `iscore` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timeimported` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_it` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetid` INT NOT NULL,
  `plugin` VARCHAR(100) NULL,
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `adminpresetid` (`adminpresetid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_it_a` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `itemid` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `itemid` (`itemid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_app` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetid` INT NOT NULL,
  `userid` INT NOT NULL,
  `time` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `adminpresetid` (`adminpresetid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_app_it` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetapplyid` INT NOT NULL,
  `configlogid` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `configlogid` (`configlogid`),
  KEY `adminpresetapplyid` (`adminpresetapplyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_app_it_a` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetapplyid` INT NOT NULL,
  `configlogid` INT NOT NULL,
  `itemname` VARCHAR(100) NULL,
  PRIMARY KEY (`id`),
  KEY `configlogid` (`configlogid`),
  KEY `adminpresetapplyid` (`adminpresetapplyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_plug` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetid` INT NOT NULL,
  `plugin` VARCHAR(100) NULL,
  `name` VARCHAR(100) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `adminpresetid` (`adminpresetid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_adminpresets_app_plug` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `adminpresetapplyid` INT NOT NULL,
  `plugin` VARCHAR(100) NULL,
  `name` VARCHAR(100) NOT NULL,
  `value` INT NOT NULL DEFAULT 0,
  `oldvalue` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `adminpresetapplyid` (`adminpresetapplyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_course_modules_viewed` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `coursemoduleid` INT NOT NULL,
  `userid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `coursemoduleid` (`coursemoduleid`),
  UNIQUE KEY `userid-coursemoduleid` (`userid`,`coursemoduleid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_xapi_states` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `component` VARCHAR(255) NOT NULL,
  `userid` INT NULL,
  `itemid` INT NOT NULL,
  `stateid` VARCHAR(255) NOT NULL,
  `statedata` LONGTEXT NULL,
  `registration` VARCHAR(255) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  PRIMARY KEY (`id`),
  KEY `component-itemid` (`component`,`itemid`),
  KEY `userid` (`userid`),
  KEY `timemodified` (`timemodified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_stored_progress` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `idnumber` VARCHAR(255) NOT NULL,
  `timestart` BIGINT NULL,
  `lastupdate` BIGINT NULL,
  `percentcompleted` DECIMAL(5,2) NULL DEFAULT 0,
  `message` VARCHAR(255) NULL,
  `haserrored` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `uid_index` (`idnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_providers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `provider` VARCHAR(255) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `config` LONGTEXT NOT NULL,
  `actionconfig` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `provider` (`provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_policy_register` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `timeaccepted` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_ai_policy_register_userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_action_generate_image` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `prompt` LONGTEXT NULL,
  `numberimages` INT NOT NULL,
  `quality` VARCHAR(21) NOT NULL,
  `aspectratio` VARCHAR(20) NULL,
  `style` VARCHAR(20) NULL,
  `sourceurl` LONGTEXT NULL,
  `revisedprompt` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_action_register` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `actionname` VARCHAR(100) NOT NULL,
  `actionid` INT NOT NULL,
  `success` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL,
  `contextid` INT NOT NULL,
  `provider` VARCHAR(100) NOT NULL,
  `errorcode` INT NULL,
  `errormessage` LONGTEXT NULL,
  `timecreated` INT NOT NULL,
  `timecompleted` INT NULL,
  `model` VARCHAR(50) NULL,
  `prompttokens` INT NULL,
  `completiontokens` INT NULL,
  `courseid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `action` (`actionname`,`actionid`),
  KEY `provider` (`actionname`,`provider`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_action_generate_text` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `prompt` LONGTEXT NULL,
  `responseid` VARCHAR(128) NULL,
  `fingerprint` VARCHAR(128) NULL,
  `generatedcontent` LONGTEXT NULL,
  `finishreason` VARCHAR(128) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_action_summarise_text` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `prompt` LONGTEXT NULL,
  `responseid` VARCHAR(128) NULL,
  `fingerprint` VARCHAR(128) NULL,
  `generatedcontent` LONGTEXT NULL,
  `finishreason` VARCHAR(128) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ai_action_explain_text` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `prompt` LONGTEXT NULL,
  `responseid` VARCHAR(128) NULL,
  `fingerprint` VARCHAR(128) NULL,
  `generatedcontent` LONGTEXT NULL,
  `finishreason` VARCHAR(128) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_sms_messages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `recipientnumber` VARCHAR(30) NOT NULL,
  `content` LONGTEXT NULL,
  `component` VARCHAR(100) NOT NULL,
  `messagetype` VARCHAR(100) NOT NULL,
  `recipientuserid` INT NULL,
  `issensitive` INT NOT NULL DEFAULT 0,
  `gatewayid` INT NULL,
  `status` VARCHAR(100) NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_sms_gateways` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `gateway` VARCHAR(255) NOT NULL,
  `enabled` INT NOT NULL DEFAULT 1,
  `config` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_shortlink` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `shortcode` VARCHAR(12) NOT NULL,
  `userid` INT NOT NULL,
  `component` VARCHAR(100) NOT NULL,
  `linktype` VARCHAR(100) NOT NULL,
  `identifier` VARCHAR(1333) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `shortcode_userid` (`userid`,`shortcode`),
  KEY `shortcode` (`shortcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_clients` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `ownercontext` INT NOT NULL,
  `status` INT NOT NULL,
  `isconfidential` INT NOT NULL DEFAULT 1,
  `granttypes` VARCHAR(255) NULL,
  `ispkcerequired` INT NOT NULL DEFAULT 1,
  `timecreated` INT NOT NULL,
  `timemodified` INT NULL,
  `lastaccessed` INT NULL,
  `scopes` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_server_clients_clientidentifier` (`clientidentifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_secrets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `secret` VARCHAR(64) NOT NULL,
  `expirytime` INT NOT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `lastaccessed` INT NULL,
  `lastexpirynotification` INT NULL,
  `expiryprocessed` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `expiryprocessed_expirytime_ix` (`expiryprocessed`,`expirytime`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_redirect_uris` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `uri` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_refresh_tokens` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `identifier` VARCHAR(255) NOT NULL,
  `accesstokenidentifier` VARCHAR(255) NOT NULL,
  `expirytime` INT NOT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_server_client_refresh_tokens_identifier` (`identifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_access_tokens` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `identifier` VARCHAR(255) NOT NULL,
  `userid` INT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `scopes` LONGTEXT NOT NULL,
  `expirytime` INT NOT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_server_client_access_tokens_identifier` (`identifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_auth_codes` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `identifier` VARCHAR(255) NOT NULL,
  `userid` INT NOT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `redirecturi` LONGTEXT NOT NULL,
  `scopes` LONGTEXT NOT NULL,
  `expirytime` INT NOT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_server_client_auth_codes_identifier` (`identifier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_oauth2_server_client_granted_scopes` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `clientidentifier` VARCHAR(255) NOT NULL,
  `userid` INT NOT NULL,
  `scope` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_oauth2_server_client_granted_scopes_clientidentifier_userid` (`clientidentifier`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_rest_api_tokens` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NULL,
  `token` VARCHAR(255) NOT NULL,
  `userid` INT NOT NULL,
  `scopes` LONGTEXT NOT NULL,
  `expirytime` INT NULL,
  `revoked` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL,
  `lastaccessed` INT NULL,
  `lastaccessip` VARCHAR(45) NULL,
  `timeexpirywarned` INT NULL,
  `timeexpirednotified` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_rest_api_tokens_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_tiny_autosave` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `elementid` VARCHAR(255) NOT NULL,
  `contextid` INT NOT NULL,
  `pagehash` VARCHAR(64) NOT NULL,
  `userid` INT NOT NULL,
  `drafttext` LONGTEXT NOT NULL,
  `draftid` INT NULL,
  `pageinstance` VARCHAR(64) NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_tiny_autosave_elementid_contextid_userid_pagehash` (`elementid`,`contextid`,`userid`,`pagehash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_airnotifier_devices` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userdeviceid` INT NOT NULL,
  `enable` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_message_airnotifier_devices_userdeviceid` (`userdeviceid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_email_messages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `useridto` INT NOT NULL,
  `conversationid` INT NOT NULL,
  `messageid` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_popup` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `messageid` INT NOT NULL,
  `isread` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `messageid-isread` (`messageid`,`isread`),
  KEY `isread` (`isread`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_message_popup_notifications` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `notificationid` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `alwaysshowdescription` INT NOT NULL DEFAULT 0,
  `nosubmissions` INT NOT NULL DEFAULT 0,
  `submissiondrafts` INT NOT NULL DEFAULT 0,
  `sendnotifications` INT NOT NULL DEFAULT 0,
  `sendlatenotifications` INT NOT NULL DEFAULT 0,
  `duedate` INT NOT NULL DEFAULT 0,
  `allowsubmissionsfromdate` INT NOT NULL DEFAULT 0,
  `grade` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `requiresubmissionstatement` INT NOT NULL DEFAULT 0,
  `completionsubmit` INT NOT NULL DEFAULT 0,
  `cutoffdate` INT NOT NULL DEFAULT 0,
  `gradingduedate` INT NOT NULL DEFAULT 0,
  `teamsubmission` INT NOT NULL DEFAULT 0,
  `requireallteammemberssubmit` INT NOT NULL DEFAULT 0,
  `teamsubmissiongroupingid` INT NOT NULL DEFAULT 0,
  `blindmarking` INT NOT NULL DEFAULT 0,
  `hidegrader` INT NOT NULL DEFAULT 0,
  `revealidentities` INT NOT NULL DEFAULT 0,
  `attemptreopenmethod` VARCHAR(10) NOT NULL DEFAULT 'untilpass',
  `maxattempts` INT NOT NULL DEFAULT 1,
  `markingworkflow` INT NOT NULL DEFAULT 0,
  `markingallocation` INT NOT NULL DEFAULT 0,
  `markercount` INT NOT NULL DEFAULT 1,
  `optionalmarkercount` INT NOT NULL DEFAULT 0,
  `multimarkmethod` VARCHAR(10) NULL,
  `multimarkrounding` INT NULL,
  `markinganonymous` INT NOT NULL DEFAULT 0,
  `sendstudentnotifications` INT NOT NULL DEFAULT 1,
  `preventsubmissionnotingroup` INT NOT NULL DEFAULT 0,
  `activity` LONGTEXT NULL,
  `activityformat` INT NOT NULL DEFAULT 0,
  `timelimit` INT NOT NULL DEFAULT 0,
  `submissionattachments` INT NOT NULL DEFAULT 0,
  `gradepenalty` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`),
  KEY `teamsubmissiongroupingid` (`teamsubmissiongroupingid`),
  KEY `gradepenalty` (`gradepenalty`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_submission` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `timestarted` INT NULL,
  `status` VARCHAR(10) NULL,
  `groupid` INT NOT NULL DEFAULT 0,
  `attemptnumber` INT NOT NULL DEFAULT 0,
  `latest` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `attemptnumber` (`attemptnumber`),
  UNIQUE KEY `uniqueattemptsubmission` (`assignment`,`userid`,`groupid`,`attemptnumber`),
  KEY `latestattempt` (`assignment`,`userid`,`groupid`,`latest`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `grader` INT NOT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NULL DEFAULT 0,
  `penalty` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `attemptnumber` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `attemptnumber` (`attemptnumber`),
  UNIQUE KEY `uniqueattemptgrade` (`assignment`,`userid`,`attemptnumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_plugin_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `plugin` VARCHAR(28) NOT NULL,
  `subtype` VARCHAR(28) NOT NULL,
  `name` VARCHAR(28) NOT NULL,
  `value` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `plugin` (`plugin`),
  KEY `subtype` (`subtype`),
  KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_user_mapping` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_user_flags` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `assignment` INT NOT NULL DEFAULT 0,
  `locked` INT NOT NULL DEFAULT 0,
  `mailed` INT NOT NULL DEFAULT 0,
  `extensionduedate` INT NOT NULL DEFAULT 0,
  `workflowstate` VARCHAR(20) NULL,
  PRIMARY KEY (`id`),
  KEY `mailed` (`mailed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_overrides` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignid` INT NOT NULL DEFAULT 0,
  `groupid` INT NULL,
  `userid` INT NULL,
  `sortorder` INT NULL,
  `allowsubmissionsfromdate` INT NULL,
  `duedate` INT NULL,
  `cutoffdate` INT NULL,
  `timelimit` INT NULL,
  `reason` LONGTEXT NULL,
  `reasonformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_mark` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `gradeid` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `marker` INT NOT NULL DEFAULT 0,
  `mark` DECIMAL(10,5) NULL,
  `workflowstate` VARCHAR(20) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assign_allocated_marker` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `student` INT NOT NULL DEFAULT 0,
  `assignment` INT NOT NULL DEFAULT 0,
  `marker` INT NOT NULL DEFAULT 0,
  `optional` INT NOT NULL DEFAULT 0,
  `enabled` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_comments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `grade` INT NOT NULL DEFAULT 0,
  `mark` INT NULL,
  `commenttext` LONGTEXT NULL,
  `commentformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_editpdf_cmnt` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `gradeid` INT NOT NULL DEFAULT 0,
  `markid` INT NULL,
  `x` INT NULL DEFAULT 0,
  `y` INT NULL DEFAULT 0,
  `width` INT NULL DEFAULT 120,
  `rawtext` LONGTEXT NULL,
  `pageno` INT NOT NULL DEFAULT 0,
  `colour` VARCHAR(10) NULL DEFAULT 'black',
  `draft` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `gradeid_pageno` (`gradeid`,`pageno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_editpdf_annot` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `gradeid` INT NOT NULL DEFAULT 0,
  `markid` INT NULL,
  `pageno` INT NOT NULL DEFAULT 0,
  `x` INT NULL DEFAULT 0,
  `y` INT NULL DEFAULT 0,
  `endx` INT NULL DEFAULT 0,
  `endy` INT NULL DEFAULT 0,
  `path` LONGTEXT NULL,
  `type` VARCHAR(10) NULL DEFAULT 'line',
  `colour` VARCHAR(10) NULL DEFAULT 'black',
  `draft` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `gradeid_pageno` (`gradeid`,`pageno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_editpdf_quick` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `rawtext` LONGTEXT NOT NULL,
  `width` INT NOT NULL DEFAULT 120,
  `colour` VARCHAR(10) NULL DEFAULT 'yellow',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_editpdf_rot` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `gradeid` INT NOT NULL DEFAULT 0,
  `markid` INT NULL,
  `pageno` INT NOT NULL DEFAULT 0,
  `pathnamehash` LONGTEXT NOT NULL,
  `isrotated` INT NOT NULL DEFAULT 0,
  `degree` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gradeid_markid_pageno` (`gradeid`,`markid`,`pageno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignfeedback_file` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `grade` INT NOT NULL DEFAULT 0,
  `mark` INT NULL,
  `numfiles` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignsubmission_file` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `submission` INT NOT NULL DEFAULT 0,
  `numfiles` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_assignsubmission_onlinetext` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assignment` INT NOT NULL DEFAULT 0,
  `submission` INT NOT NULL DEFAULT 0,
  `onlinetext` LONGTEXT NULL,
  `onlineformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_bigbluebuttonbn` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 1,
  `meetingid` VARCHAR(255) NOT NULL,
  `moderatorpass` VARCHAR(255) NOT NULL,
  `viewerpass` VARCHAR(255) NOT NULL,
  `wait` INT NOT NULL DEFAULT 0,
  `record` INT NOT NULL DEFAULT 0,
  `recordallfromstart` INT NOT NULL DEFAULT 0,
  `recordhidebutton` INT NOT NULL DEFAULT 0,
  `welcome` LONGTEXT NULL,
  `voicebridge` INT NOT NULL DEFAULT 0,
  `openingtime` INT NOT NULL DEFAULT 0,
  `closingtime` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `presentation` LONGTEXT NULL,
  `participants` LONGTEXT NULL,
  `userlimit` INT NOT NULL DEFAULT 0,
  `recordings_html` INT NOT NULL DEFAULT 0,
  `recordings_deleted` INT NOT NULL DEFAULT 1,
  `recordings_imported` INT NOT NULL DEFAULT 0,
  `recordings_preview` INT NOT NULL DEFAULT 0,
  `clienttype` INT NOT NULL DEFAULT 0,
  `muteonstart` INT NOT NULL DEFAULT 0,
  `disablecam` INT NOT NULL DEFAULT 0,
  `disablemic` INT NOT NULL DEFAULT 0,
  `disableprivatechat` INT NOT NULL DEFAULT 0,
  `disablepublicchat` INT NOT NULL DEFAULT 0,
  `disablenote` INT NOT NULL DEFAULT 0,
  `hideuserlist` INT NOT NULL DEFAULT 0,
  `completionattendance` INT NOT NULL DEFAULT 0,
  `completionengagementchats` INT NOT NULL DEFAULT 0,
  `completionengagementtalks` INT NOT NULL DEFAULT 0,
  `completionengagementraisehand` INT NOT NULL DEFAULT 0,
  `completionengagementpollvotes` INT NOT NULL DEFAULT 0,
  `completionengagementemojis` INT NOT NULL DEFAULT 0,
  `guestallowed` INT NULL DEFAULT 0,
  `mustapproveuser` INT NULL DEFAULT 1,
  `guestlinkuid` VARCHAR(1024) NULL,
  `guestpassword` VARCHAR(255) NULL,
  `showpresentation` INT NOT NULL DEFAULT 1,
  `grade` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_bigbluebuttonbn_logs` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `bigbluebuttonbnid` INT NOT NULL,
  `userid` INT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `meetingid` VARCHAR(256) NOT NULL,
  `log` VARCHAR(32) NOT NULL,
  `meta` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `log` (`log`),
  KEY `logrow` (`courseid`,`bigbluebuttonbnid`,`userid`,`log`),
  KEY `userlog` (`userid`,`log`),
  KEY `course_bbbid_ix` (`courseid`,`bigbluebuttonbnid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_bigbluebuttonbn_recordings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `courseid` INT NOT NULL,
  `bigbluebuttonbnid` INT NOT NULL,
  `groupid` INT NULL,
  `recordingid` VARCHAR(64) NOT NULL,
  `headless` INT NOT NULL DEFAULT 0,
  `imported` INT NOT NULL DEFAULT 0,
  `status` INT NOT NULL DEFAULT 0,
  `importeddata` LONGTEXT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `recordingid` (`recordingid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_bbbext_complex` (
  `id` INT AUTO_INCREMENT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_bbbext_simple` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `bigbluebuttonbnid` INT NULL,
  `newfield` INT NULL,
  `completionextraisehandtwice` INT NOT NULL DEFAULT 0,
  `meetingevents` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_bbbext_simple_bigbluebuttonbnid` (`bigbluebuttonbnid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_book` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `numbering` INT NOT NULL DEFAULT 0,
  `navstyle` INT NOT NULL DEFAULT 1,
  `customtitles` INT NOT NULL DEFAULT 0,
  `revision` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_book_chapters` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `bookid` INT NOT NULL DEFAULT 0,
  `pagenum` INT NOT NULL DEFAULT 0,
  `subchapter` INT NOT NULL DEFAULT 0,
  `title` VARCHAR(1333) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `contentformat` INT NOT NULL DEFAULT 0,
  `hidden` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `importsrc` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `bookid` (`bookid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_choice` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `publish` INT NOT NULL DEFAULT 0,
  `showresults` INT NOT NULL DEFAULT 0,
  `display` INT NOT NULL DEFAULT 0,
  `allowupdate` INT NOT NULL DEFAULT 0,
  `allowmultiple` INT NOT NULL DEFAULT 0,
  `showunanswered` INT NOT NULL DEFAULT 0,
  `includeinactive` INT NOT NULL DEFAULT 1,
  `limitanswers` INT NOT NULL DEFAULT 0,
  `timeopen` INT NOT NULL DEFAULT 0,
  `timeclose` INT NOT NULL DEFAULT 0,
  `showpreview` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `completionsubmit` INT NOT NULL DEFAULT 0,
  `showavailable` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_choice_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `choiceid` INT NOT NULL DEFAULT 0,
  `text` LONGTEXT NULL,
  `maxanswers` INT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_choice_answers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `choiceid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `optionid` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_data` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `comments` INT NOT NULL DEFAULT 0,
  `timeavailablefrom` INT NOT NULL DEFAULT 0,
  `timeavailableto` INT NOT NULL DEFAULT 0,
  `timeviewfrom` INT NOT NULL DEFAULT 0,
  `timeviewto` INT NOT NULL DEFAULT 0,
  `requiredentries` INT NOT NULL DEFAULT 0,
  `requiredentriestoview` INT NOT NULL DEFAULT 0,
  `maxentries` INT NOT NULL DEFAULT 0,
  `rssarticles` INT NOT NULL DEFAULT 0,
  `singletemplate` LONGTEXT NULL,
  `listtemplate` LONGTEXT NULL,
  `listtemplateheader` LONGTEXT NULL,
  `listtemplatefooter` LONGTEXT NULL,
  `addtemplate` LONGTEXT NULL,
  `rsstemplate` LONGTEXT NULL,
  `rsstitletemplate` LONGTEXT NULL,
  `csstemplate` LONGTEXT NULL,
  `jstemplate` LONGTEXT NULL,
  `asearchtemplate` LONGTEXT NULL,
  `approval` INT NOT NULL DEFAULT 0,
  `manageapproved` INT NOT NULL DEFAULT 1,
  `scale` INT NOT NULL DEFAULT 0,
  `assessed` INT NOT NULL DEFAULT 0,
  `assesstimestart` INT NOT NULL DEFAULT 0,
  `assesstimefinish` INT NOT NULL DEFAULT 0,
  `defaultsort` INT NOT NULL DEFAULT 0,
  `defaultsortdir` INT NOT NULL DEFAULT 0,
  `editany` INT NOT NULL DEFAULT 0,
  `notification` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `config` LONGTEXT NULL,
  `completionentries` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_data_fields` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `dataid` INT NOT NULL DEFAULT 0,
  `type` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `required` INT NOT NULL DEFAULT 0,
  `param1` LONGTEXT NULL,
  `param2` LONGTEXT NULL,
  `param3` LONGTEXT NULL,
  `param4` LONGTEXT NULL,
  `param5` LONGTEXT NULL,
  `param6` LONGTEXT NULL,
  `param7` LONGTEXT NULL,
  `param8` LONGTEXT NULL,
  `param9` LONGTEXT NULL,
  `param10` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `type-dataid` (`type`,`dataid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_data_records` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `dataid` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `approved` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_data_content` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `fieldid` INT NOT NULL DEFAULT 0,
  `recordid` INT NOT NULL DEFAULT 0,
  `content` LONGTEXT NULL,
  `content1` LONGTEXT NULL,
  `content2` LONGTEXT NULL,
  `content3` LONGTEXT NULL,
  `content4` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `anonymous` INT NOT NULL DEFAULT 1,
  `email_notification` INT NOT NULL DEFAULT 1,
  `multiple_submit` INT NOT NULL DEFAULT 1,
  `autonumbering` INT NOT NULL DEFAULT 1,
  `site_after_submit` VARCHAR(255) NOT NULL,
  `page_after_submit` LONGTEXT NOT NULL,
  `page_after_submitformat` INT NOT NULL DEFAULT 0,
  `publish_stats` INT NOT NULL DEFAULT 0,
  `timeopen` INT NOT NULL DEFAULT 0,
  `timeclose` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `completionsubmit` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_template` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `ispublic` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_item` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `feedback` INT NOT NULL DEFAULT 0,
  `template` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `label` VARCHAR(255) NOT NULL,
  `presentation` LONGTEXT NOT NULL,
  `typ` VARCHAR(255) NOT NULL,
  `hasvalue` INT NOT NULL DEFAULT 0,
  `position` INT NOT NULL DEFAULT 0,
  `required` INT NOT NULL DEFAULT 0,
  `dependitem` INT NOT NULL DEFAULT 0,
  `dependvalue` VARCHAR(255) NOT NULL,
  `options` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_completed` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `feedback` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `random_response` INT NOT NULL DEFAULT 0,
  `anonymous_response` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_completedtmp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `feedback` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `guestid` VARCHAR(255) NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  `random_response` INT NOT NULL DEFAULT 0,
  `anonymous_response` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_value` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course_id` INT NOT NULL DEFAULT 0,
  `item` INT NOT NULL DEFAULT 0,
  `completed` INT NOT NULL DEFAULT 0,
  `tmp_completed` INT NOT NULL DEFAULT 0,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  UNIQUE KEY `completed_item` (`completed`,`item`,`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_valuetmp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course_id` INT NOT NULL DEFAULT 0,
  `item` INT NOT NULL DEFAULT 0,
  `completed` INT NOT NULL DEFAULT 0,
  `tmp_completed` INT NOT NULL DEFAULT 0,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  UNIQUE KEY `completed_item` (`completed`,`item`,`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_feedback_sitecourse_map` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `feedbackid` INT NOT NULL DEFAULT 0,
  `courseid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_folder` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `revision` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `display` INT NOT NULL DEFAULT 0,
  `showexpanded` INT NOT NULL DEFAULT 1,
  `showdownloadfolder` INT NOT NULL DEFAULT 1,
  `forcedownload` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `type` VARCHAR(20) NOT NULL DEFAULT 'general',
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `duedate` INT NOT NULL DEFAULT 0,
  `cutoffdate` INT NOT NULL DEFAULT 0,
  `assessed` INT NOT NULL DEFAULT 0,
  `assesstimestart` INT NOT NULL DEFAULT 0,
  `assesstimefinish` INT NOT NULL DEFAULT 0,
  `scale` INT NOT NULL DEFAULT 0,
  `grade_forum` INT NOT NULL DEFAULT 0,
  `grade_forum_notify` INT NOT NULL DEFAULT 0,
  `maxbytes` INT NOT NULL DEFAULT 0,
  `maxattachments` INT NOT NULL DEFAULT 1,
  `forcesubscribe` INT NOT NULL DEFAULT 0,
  `trackingtype` INT NOT NULL DEFAULT 1,
  `rsstype` INT NOT NULL DEFAULT 0,
  `rssarticles` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `warnafter` INT NOT NULL DEFAULT 0,
  `blockafter` INT NOT NULL DEFAULT 0,
  `blockperiod` INT NOT NULL DEFAULT 0,
  `completiondiscussions` INT NOT NULL DEFAULT 0,
  `completionreplies` INT NOT NULL DEFAULT 0,
  `completionposts` INT NOT NULL DEFAULT 0,
  `displaywordcount` INT NOT NULL DEFAULT 0,
  `lockdiscussionafter` INT NOT NULL DEFAULT 0,
  `showimmediately` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_discussions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `forum` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `firstpost` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT -1,
  `assessed` INT NOT NULL DEFAULT 1,
  `timemodified` INT NOT NULL DEFAULT 0,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timestart` INT NOT NULL DEFAULT 0,
  `timeend` INT NOT NULL DEFAULT 0,
  `pinned` INT NOT NULL DEFAULT 0,
  `timelocked` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_posts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `discussion` INT NOT NULL DEFAULT 0,
  `parent` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `created` INT NOT NULL DEFAULT 0,
  `modified` INT NOT NULL DEFAULT 0,
  `mailed` INT NOT NULL DEFAULT 0,
  `subject` VARCHAR(255) NOT NULL,
  `message` LONGTEXT NOT NULL,
  `messageformat` INT NOT NULL DEFAULT 0,
  `messagetrust` INT NOT NULL DEFAULT 0,
  `attachment` VARCHAR(100) NOT NULL,
  `totalscore` INT NOT NULL DEFAULT 0,
  `mailnow` INT NOT NULL DEFAULT 0,
  `deleted` INT NOT NULL DEFAULT 0,
  `privatereplyto` INT NOT NULL DEFAULT 0,
  `wordcount` BIGINT NULL,
  `charcount` BIGINT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `created` (`created`),
  KEY `mailed` (`mailed`),
  KEY `privatereplyto` (`privatereplyto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_queue` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `discussionid` INT NOT NULL DEFAULT 0,
  `postid` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_subscriptions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `forum` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_forum_subscriptions_userid_forum` (`userid`,`forum`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_digests` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `forum` INT NOT NULL,
  `maildigest` INT NOT NULL DEFAULT -1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_forum_digests_forum_userid_maildigest` (`forum`,`userid`,`maildigest`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_read` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `forumid` INT NOT NULL DEFAULT 0,
  `discussionid` INT NOT NULL DEFAULT 0,
  `postid` INT NOT NULL DEFAULT 0,
  `firstread` INT NOT NULL DEFAULT 0,
  `lastread` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `forumid-userid` (`forumid`,`userid`),
  KEY `discussionid-userid` (`discussionid`,`userid`),
  KEY `postid-userid` (`postid`,`userid`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_track_prefs` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `forumid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid-forumid` (`userid`,`forumid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_discussion_subs` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `forum` INT NOT NULL,
  `userid` INT NOT NULL,
  `discussion` INT NOT NULL,
  `preference` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_forum_discussion_subs_userid_discussion` (`userid`,`discussion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_forum_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `forum` INT NOT NULL,
  `itemnumber` INT NOT NULL,
  `userid` INT NOT NULL,
  `grade` DECIMAL(10,5) NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  UNIQUE KEY `forumusergrade` (`forum`,`itemnumber`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `allowduplicatedentries` INT NOT NULL DEFAULT 0,
  `displayformat` VARCHAR(50) NOT NULL DEFAULT 'dictionary',
  `mainglossary` INT NOT NULL DEFAULT 0,
  `showspecial` INT NOT NULL DEFAULT 1,
  `showalphabet` INT NOT NULL DEFAULT 1,
  `showall` INT NOT NULL DEFAULT 1,
  `allowcomments` INT NOT NULL DEFAULT 0,
  `allowprintview` INT NOT NULL DEFAULT 1,
  `usedynalink` INT NOT NULL DEFAULT 1,
  `defaultapproval` INT NOT NULL DEFAULT 1,
  `approvaldisplayformat` VARCHAR(50) NOT NULL DEFAULT 'default',
  `globalglossary` INT NOT NULL DEFAULT 0,
  `entbypage` INT NOT NULL DEFAULT 10,
  `editalways` INT NOT NULL DEFAULT 0,
  `rsstype` INT NOT NULL DEFAULT 0,
  `rssarticles` INT NOT NULL DEFAULT 0,
  `assessed` INT NOT NULL DEFAULT 0,
  `assesstimestart` INT NOT NULL DEFAULT 0,
  `assesstimefinish` INT NOT NULL DEFAULT 0,
  `scale` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `completionentries` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary_entries` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `glossaryid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `concept` VARCHAR(255) NOT NULL,
  `definition` LONGTEXT NOT NULL,
  `definitionformat` INT NOT NULL DEFAULT 0,
  `definitiontrust` INT NOT NULL DEFAULT 0,
  `attachment` VARCHAR(100) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `teacherentry` INT NOT NULL DEFAULT 0,
  `sourceglossaryid` INT NOT NULL DEFAULT 0,
  `usedynalink` INT NOT NULL DEFAULT 1,
  `casesensitive` INT NOT NULL DEFAULT 0,
  `fullmatch` INT NOT NULL DEFAULT 1,
  `approved` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `concept` (`concept`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary_alias` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `entryid` INT NOT NULL DEFAULT 0,
  `alias` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `glossaryid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `usedynalink` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary_entries_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `categoryid` INT NOT NULL DEFAULT 0,
  `entryid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_glossary_formats` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `popupformatname` VARCHAR(50) NOT NULL,
  `visible` INT NOT NULL DEFAULT 1,
  `showgroup` INT NOT NULL DEFAULT 1,
  `showtabs` VARCHAR(100) NULL,
  `defaultmode` VARCHAR(50) NOT NULL,
  `defaulthook` VARCHAR(50) NOT NULL,
  `sortkey` VARCHAR(50) NOT NULL,
  `sortorder` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5pactivity` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `grade` INT NULL DEFAULT 0,
  `displayoptions` INT NOT NULL DEFAULT 0,
  `enabletracking` INT NOT NULL DEFAULT 1,
  `grademethod` INT NOT NULL DEFAULT 1,
  `reviewmode` INT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5pactivity_attempts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `h5pactivityid` INT NOT NULL,
  `userid` BIGINT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `attempt` INT NOT NULL DEFAULT 1,
  `rawscore` INT NULL DEFAULT 0,
  `maxscore` INT NULL DEFAULT 0,
  `scaled` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `duration` INT NULL DEFAULT 0,
  `completion` INT NULL,
  `success` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_h5pactivity_attempts_h5pactivityid_userid_attempt` (`h5pactivityid`,`userid`,`attempt`),
  KEY `timecreated` (`timecreated`),
  KEY `h5pactivityid-timecreated` (`h5pactivityid`,`timecreated`),
  KEY `h5pactivityid-userid` (`h5pactivityid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_h5pactivity_attempts_results` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `attemptid` INT NOT NULL,
  `subcontent` VARCHAR(128) NULL,
  `timecreated` INT NOT NULL,
  `interactiontype` VARCHAR(128) NULL,
  `description` LONGTEXT NULL,
  `correctpattern` LONGTEXT NULL,
  `response` LONGTEXT NOT NULL,
  `additionals` LONGTEXT NULL,
  `rawscore` INT NOT NULL DEFAULT 0,
  `maxscore` INT NOT NULL DEFAULT 0,
  `duration` INT NULL DEFAULT 0,
  `completion` INT NULL,
  `success` INT NULL,
  PRIMARY KEY (`id`),
  KEY `attemptid-timecreated` (`attemptid`,`timecreated`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_imscp` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `revision` INT NOT NULL DEFAULT 0,
  `keepold` INT NOT NULL DEFAULT -1,
  `structure` LONGTEXT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_label` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `practice` INT NOT NULL DEFAULT 0,
  `modattempts` INT NOT NULL DEFAULT 0,
  `usepassword` INT NOT NULL DEFAULT 0,
  `password` VARCHAR(32) NOT NULL,
  `dependency` INT NOT NULL DEFAULT 0,
  `conditions` LONGTEXT NOT NULL,
  `grade` INT NOT NULL DEFAULT 0,
  `custom` INT NOT NULL DEFAULT 0,
  `ongoing` INT NOT NULL DEFAULT 0,
  `usemaxgrade` INT NOT NULL DEFAULT 0,
  `maxanswers` INT NOT NULL DEFAULT 4,
  `maxattempts` INT NOT NULL DEFAULT 5,
  `review` INT NOT NULL DEFAULT 0,
  `nextpagedefault` INT NOT NULL DEFAULT 0,
  `feedback` INT NOT NULL DEFAULT 1,
  `minquestions` INT NOT NULL DEFAULT 0,
  `maxpages` INT NOT NULL DEFAULT 0,
  `timelimit` INT NOT NULL DEFAULT 0,
  `retake` INT NOT NULL DEFAULT 1,
  `activitylink` INT NOT NULL DEFAULT 0,
  `mediafile` VARCHAR(255) NOT NULL,
  `mediaheight` INT NOT NULL DEFAULT 100,
  `mediawidth` INT NOT NULL DEFAULT 650,
  `mediaclose` INT NOT NULL DEFAULT 0,
  `slideshow` INT NOT NULL DEFAULT 0,
  `width` INT NOT NULL DEFAULT 640,
  `height` INT NOT NULL DEFAULT 480,
  `bgcolor` VARCHAR(7) NOT NULL DEFAULT '#FFFFFF',
  `displayleft` INT NOT NULL DEFAULT 0,
  `displayleftif` INT NOT NULL DEFAULT 0,
  `progressbar` INT NOT NULL DEFAULT 0,
  `available` INT NOT NULL DEFAULT 0,
  `deadline` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `completionendreached` INT NULL DEFAULT 0,
  `completiontimespent` BIGINT NULL DEFAULT 0,
  `allowofflineattempts` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_pages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `prevpageid` INT NOT NULL DEFAULT 0,
  `nextpageid` INT NOT NULL DEFAULT 0,
  `qtype` INT NOT NULL DEFAULT 0,
  `qoption` INT NOT NULL DEFAULT 0,
  `layout` INT NOT NULL DEFAULT 1,
  `display` INT NOT NULL DEFAULT 1,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `title` VARCHAR(255) NOT NULL,
  `contents` LONGTEXT NOT NULL,
  `contentsformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_answers` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `pageid` INT NOT NULL DEFAULT 0,
  `jumpto` BIGINT NOT NULL DEFAULT 0,
  `grade` INT NOT NULL DEFAULT 0,
  `score` INT NOT NULL DEFAULT 0,
  `flags` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `answer` LONGTEXT NULL,
  `answerformat` INT NOT NULL DEFAULT 0,
  `response` LONGTEXT NULL,
  `responseformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_attempts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `pageid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `answerid` INT NOT NULL DEFAULT 0,
  `retry` INT NOT NULL DEFAULT 0,
  `correct` INT NOT NULL DEFAULT 0,
  `useranswer` LONGTEXT NULL,
  `timeseen` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `grade` DOUBLE NOT NULL DEFAULT 0,
  `late` INT NOT NULL DEFAULT 0,
  `completed` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_timer` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `starttime` INT NOT NULL DEFAULT 0,
  `lessontime` INT NOT NULL DEFAULT 0,
  `completed` INT NULL DEFAULT 0,
  `timemodifiedoffline` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_branch` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `pageid` INT NOT NULL DEFAULT 0,
  `retry` INT NOT NULL DEFAULT 0,
  `flag` INT NOT NULL DEFAULT 0,
  `timeseen` INT NOT NULL DEFAULT 0,
  `nextpageid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lesson_overrides` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `lessonid` INT NOT NULL DEFAULT 0,
  `groupid` INT NULL,
  `userid` INT NULL,
  `available` INT NULL,
  `deadline` INT NULL,
  `timelimit` INT NULL,
  `review` INT NULL,
  `maxattempts` INT NULL,
  `retake` INT NULL,
  `password` VARCHAR(32) NULL,
  `reason` LONGTEXT NULL,
  `reasonformat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `typeid` INT NULL,
  `toolurl` LONGTEXT NOT NULL,
  `securetoolurl` LONGTEXT NULL,
  `instructorchoicesendname` INT NULL,
  `instructorchoicesendemailaddr` INT NULL,
  `instructorchoiceallowroster` INT NULL,
  `instructorchoiceallowsetting` INT NULL,
  `instructorcustomparameters` LONGTEXT NULL,
  `instructorchoiceacceptgrades` INT NULL,
  `grade` INT NOT NULL DEFAULT 100,
  `launchcontainer` INT NOT NULL DEFAULT 1,
  `resourcekey` VARCHAR(255) NULL,
  `password` VARCHAR(255) NULL,
  `debuglaunch` INT NOT NULL DEFAULT 0,
  `showtitlelaunch` INT NOT NULL DEFAULT 0,
  `showdescriptionlaunch` INT NOT NULL DEFAULT 0,
  `servicesalt` VARCHAR(40) NULL,
  `icon` LONGTEXT NULL,
  `secureicon` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_tool_proxies` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL DEFAULT 'Tool Provider',
  `regurl` LONGTEXT NULL,
  `state` INT NOT NULL DEFAULT 1,
  `guid` VARCHAR(255) NULL,
  `secret` VARCHAR(255) NULL,
  `vendorcode` VARCHAR(255) NULL,
  `capabilityoffered` LONGTEXT NOT NULL,
  `serviceoffered` LONGTEXT NOT NULL,
  `toolproxy` LONGTEXT NULL,
  `createdby` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guid` (`guid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_types` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL DEFAULT 'basiclti Activity',
  `baseurl` LONGTEXT NOT NULL,
  `tooldomain` VARCHAR(255) NOT NULL,
  `state` INT NOT NULL DEFAULT 2,
  `course` INT NOT NULL,
  `coursevisible` INT NOT NULL DEFAULT 0,
  `ltiversion` VARCHAR(10) NOT NULL,
  `clientid` VARCHAR(255) NULL,
  `toolproxyid` INT NULL,
  `enabledcapability` LONGTEXT NULL,
  `parameter` LONGTEXT NULL,
  `icon` LONGTEXT NULL,
  `secureicon` LONGTEXT NULL,
  `createdby` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `description` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  KEY `course` (`course`),
  KEY `tooldomain` (`tooldomain`),
  UNIQUE KEY `clientid` (`clientid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_types_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `typeid` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `typeid` (`typeid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_tool_settings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `toolproxyid` INT NOT NULL,
  `typeid` INT NULL,
  `course` INT NULL,
  `coursemoduleid` INT NULL,
  `settings` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_submission` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `ltiid` INT NOT NULL,
  `userid` INT NOT NULL,
  `datesubmitted` INT NOT NULL,
  `dateupdated` INT NOT NULL,
  `gradepercent` DECIMAL(10,5) NOT NULL,
  `originalgrade` DECIMAL(10,5) NOT NULL,
  `launchid` INT NOT NULL,
  `state` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ltiid` (`ltiid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_access_tokens` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `typeid` INT NOT NULL,
  `scope` LONGTEXT NOT NULL,
  `token` VARCHAR(128) NOT NULL,
  `validuntil` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `lastaccess` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_types_categories` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `typeid` INT NOT NULL,
  `categoryid` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_lti_coursevisible` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `typeid` INT NOT NULL,
  `courseid` INT NOT NULL,
  `coursevisible` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `courseid` (`courseid`),
  KEY `typeid` (`typeid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_ltiservice_gradebookservices` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `gradeitemid` INT NOT NULL,
  `courseid` INT NOT NULL,
  `toolproxyid` INT NULL,
  `typeid` INT NULL,
  `baseurl` LONGTEXT NULL,
  `ltilinkid` INT NULL,
  `resourceid` VARCHAR(512) NULL,
  `tag` VARCHAR(255) NULL,
  `subreviewurl` LONGTEXT NULL,
  `subreviewparams` LONGTEXT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_page` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `content` LONGTEXT NULL,
  `contentformat` INT NOT NULL DEFAULT 0,
  `legacyfiles` INT NOT NULL DEFAULT 0,
  `legacyfileslast` INT NULL,
  `display` INT NOT NULL DEFAULT 0,
  `displayoptions` LONGTEXT NULL,
  `revision` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qbank` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `type` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quizaccess_seb_quizsettings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quizid` INT NOT NULL,
  `cmid` INT NOT NULL,
  `templateid` INT NOT NULL,
  `requiresafeexambrowser` INT NOT NULL,
  `showsebtaskbar` INT NULL,
  `showwificontrol` INT NULL,
  `showreloadbutton` INT NULL,
  `showtime` INT NULL,
  `showkeyboardlayout` INT NULL,
  `allowuserquitseb` INT NULL,
  `quitpassword` LONGTEXT NULL,
  `linkquitseb` LONGTEXT NULL,
  `userconfirmquit` INT NULL,
  `enableaudiocontrol` INT NULL,
  `muteonstartup` INT NULL,
  `allowcapturecamera` INT NULL,
  `allowcapturemicrophone` INT NULL,
  `allowscreencapture` INT NULL,
  `alloweddisplaysmaxnumber` INT NULL,
  `allowspellchecking` INT NULL,
  `allowreloadinexam` INT NULL,
  `activateurlfiltering` INT NULL,
  `filterembeddedcontent` INT NULL,
  `expressionsallowed` LONGTEXT NULL,
  `regexallowed` LONGTEXT NULL,
  `expressionsblocked` LONGTEXT NULL,
  `regexblocked` LONGTEXT NULL,
  `allowedbrowserexamkeys` LONGTEXT NULL,
  `showsebdownloadlink` INT NULL,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_quizaccess_seb_quizsettings_quizid` (`quizid`),
  UNIQUE KEY `uniq_quizaccess_seb_quizsettings_cmid` (`cmid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quizaccess_seb_template` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `enabled` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `usermodified` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `timeopen` INT NOT NULL DEFAULT 0,
  `timeclose` INT NOT NULL DEFAULT 0,
  `timelimit` INT NOT NULL DEFAULT 0,
  `overduehandling` VARCHAR(16) NOT NULL DEFAULT 'autoabandon',
  `graceperiod` INT NOT NULL DEFAULT 0,
  `preferredbehaviour` VARCHAR(32) NOT NULL,
  `canredoquestions` INT NOT NULL DEFAULT 0,
  `attempts` INT NOT NULL DEFAULT 0,
  `attemptonlast` INT NOT NULL DEFAULT 0,
  `grademethod` INT NOT NULL DEFAULT 1,
  `decimalpoints` INT NOT NULL DEFAULT 2,
  `questiondecimalpoints` INT NOT NULL DEFAULT -1,
  `reviewattempt` INT NOT NULL DEFAULT 0,
  `reviewcorrectness` INT NOT NULL DEFAULT 0,
  `reviewmaxmarks` INT NOT NULL DEFAULT 0,
  `reviewmarks` INT NOT NULL DEFAULT 0,
  `reviewspecificfeedback` INT NOT NULL DEFAULT 0,
  `reviewgeneralfeedback` INT NOT NULL DEFAULT 0,
  `reviewrightanswer` INT NOT NULL DEFAULT 0,
  `reviewoverallfeedback` INT NOT NULL DEFAULT 0,
  `questionsperpage` INT NOT NULL DEFAULT 0,
  `navmethod` VARCHAR(16) NOT NULL DEFAULT 'free',
  `shuffleanswers` INT NOT NULL DEFAULT 0,
  `sumgrades` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `password` VARCHAR(255) NOT NULL,
  `subnet` VARCHAR(255) NOT NULL,
  `browsersecurity` VARCHAR(32) NOT NULL,
  `delay1` INT NOT NULL DEFAULT 0,
  `delay2` INT NOT NULL DEFAULT 0,
  `showuserpicture` INT NOT NULL DEFAULT 0,
  `showblocks` INT NOT NULL DEFAULT 0,
  `completionattemptsexhausted` INT NULL DEFAULT 0,
  `completionminattempts` INT NOT NULL DEFAULT 0,
  `allowofflineattempts` INT NULL DEFAULT 0,
  `precreateattempts` INT NULL,
  `duedate` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_grade_items` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quizid` INT NOT NULL,
  `sortorder` INT NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quizid-sortorder` (`quizid`,`sortorder`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_slots` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `slot` INT NOT NULL,
  `quizid` INT NOT NULL DEFAULT 0,
  `page` INT NOT NULL,
  `displaynumber` VARCHAR(16) NULL,
  `requireprevious` INT NOT NULL DEFAULT 0,
  `maxmark` DECIMAL(12,7) NOT NULL DEFAULT 0,
  `quizgradeitemid` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quizid-slot` (`quizid`,`slot`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_sections` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quizid` INT NOT NULL,
  `firstslot` INT NOT NULL,
  `heading` VARCHAR(1333) NULL,
  `shufflequestions` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quizid-firstslot` (`quizid`,`firstslot`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_feedback` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quizid` INT NOT NULL DEFAULT 0,
  `feedbacktext` LONGTEXT NOT NULL,
  `feedbacktextformat` INT NOT NULL DEFAULT 0,
  `mingrade` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `maxgrade` DECIMAL(10,5) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_overrides` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quiz` INT NOT NULL DEFAULT 0,
  `groupid` INT NULL,
  `userid` INT NULL,
  `timeopen` INT NULL,
  `timeclose` INT NULL,
  `timelimit` INT NULL,
  `attempts` INT NULL,
  `password` VARCHAR(255) NULL,
  `reason` LONGTEXT NULL,
  `reasonformat` INT NOT NULL DEFAULT 0,
  `duedate` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_attempts` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quiz` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `attempt` INT NOT NULL DEFAULT 0,
  `uniqueid` INT NOT NULL DEFAULT 0,
  `layout` LONGTEXT NOT NULL,
  `currentpage` INT NOT NULL DEFAULT 0,
  `preview` INT NOT NULL DEFAULT 0,
  `state` VARCHAR(16) NOT NULL DEFAULT 'inprogress',
  `timestart` INT NOT NULL DEFAULT 0,
  `timefinish` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `timemodifiedoffline` INT NOT NULL DEFAULT 0,
  `timecheckstate` INT NULL DEFAULT 0,
  `sumgrades` DECIMAL(10,5) NULL,
  `gradednotificationsenttime` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_quiz_attempts_uniqueid` (`uniqueid`),
  UNIQUE KEY `quiz-userid-attempt` (`quiz`,`userid`,`attempt`),
  KEY `state-timecheckstate` (`state`,`timecheckstate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `quiz` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_reports` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `name` VARCHAR(255) NULL,
  `displayorder` INT NOT NULL,
  `capability` VARCHAR(255) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_overview_regrades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionusageid` INT NOT NULL,
  `slot` INT NOT NULL,
  `newfraction` DECIMAL(12,7) NULL,
  `oldfraction` DECIMAL(12,7) NULL,
  `regraded` INT NOT NULL,
  `timemodified` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_quiz_statistics` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `hashcode` VARCHAR(40) NOT NULL,
  `whichattempts` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `firstattemptscount` INT NOT NULL,
  `highestattemptscount` INT NOT NULL,
  `lastattemptscount` INT NOT NULL,
  `allattemptscount` INT NOT NULL,
  `firstattemptsavg` DECIMAL(15,5) NULL,
  `highestattemptsavg` DECIMAL(15,5) NULL,
  `lastattemptsavg` DECIMAL(15,5) NULL,
  `allattemptsavg` DECIMAL(15,5) NULL,
  `median` DECIMAL(15,5) NULL,
  `standarddeviation` DECIMAL(15,5) NULL,
  `skewness` DECIMAL(15,10) NULL,
  `kurtosis` DECIMAL(15,5) NULL,
  `cic` DECIMAL(15,10) NULL,
  `errorratio` DECIMAL(15,10) NULL,
  `standarderror` DECIMAL(15,10) NULL,
  PRIMARY KEY (`id`),
  KEY `hashcode` (`hashcode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_resource` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `tobemigrated` INT NOT NULL DEFAULT 0,
  `legacyfiles` INT NOT NULL DEFAULT 0,
  `legacyfileslast` INT NULL,
  `display` INT NOT NULL DEFAULT 0,
  `displayoptions` LONGTEXT NULL,
  `filterfiles` INT NOT NULL DEFAULT 0,
  `revision` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_resource_old` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `type` VARCHAR(30) NOT NULL,
  `reference` VARCHAR(255) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `alltext` LONGTEXT NOT NULL,
  `popup` LONGTEXT NOT NULL,
  `options` VARCHAR(255) NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  `oldid` INT NOT NULL,
  `cmid` INT NULL,
  `newmodule` VARCHAR(50) NULL,
  `newid` INT NULL,
  `migrated` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `oldid` (`oldid`),
  KEY `cmid` (`cmid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `scormtype` VARCHAR(50) NOT NULL DEFAULT 'local',
  `reference` VARCHAR(255) NOT NULL,
  `intro` LONGTEXT NOT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `version` VARCHAR(9) NOT NULL,
  `maxgrade` DOUBLE NOT NULL DEFAULT 0,
  `grademethod` INT NOT NULL DEFAULT 0,
  `whatgrade` INT NOT NULL DEFAULT 0,
  `maxattempt` INT NOT NULL DEFAULT 1,
  `forcecompleted` INT NOT NULL DEFAULT 0,
  `forcenewattempt` INT NOT NULL DEFAULT 0,
  `lastattemptlock` INT NOT NULL DEFAULT 0,
  `masteryoverride` INT NOT NULL DEFAULT 1,
  `displayattemptstatus` INT NOT NULL DEFAULT 1,
  `displaycoursestructure` INT NOT NULL DEFAULT 0,
  `updatefreq` INT NOT NULL DEFAULT 0,
  `sha1hash` VARCHAR(40) NULL,
  `md5hash` VARCHAR(32) NOT NULL,
  `revision` INT NOT NULL DEFAULT 0,
  `launch` INT NOT NULL DEFAULT 0,
  `skipview` INT NOT NULL DEFAULT 1,
  `hidebrowse` INT NOT NULL DEFAULT 0,
  `hidetoc` INT NOT NULL DEFAULT 0,
  `nav` INT NOT NULL DEFAULT 1,
  `navpositionleft` INT NULL DEFAULT -100,
  `navpositiontop` INT NULL DEFAULT -100,
  `auto` INT NOT NULL DEFAULT 0,
  `popup` INT NOT NULL DEFAULT 0,
  `options` VARCHAR(255) NOT NULL,
  `width` INT NOT NULL DEFAULT 100,
  `height` INT NOT NULL DEFAULT 600,
  `timeopen` INT NOT NULL DEFAULT 0,
  `timeclose` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `completionstatusrequired` INT NULL,
  `completionscorerequired` INT NULL,
  `completionstatusallscos` INT NULL,
  `autocommit` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_scoes` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scorm` INT NOT NULL DEFAULT 0,
  `manifest` VARCHAR(255) NOT NULL,
  `organization` VARCHAR(255) NOT NULL,
  `parent` VARCHAR(255) NOT NULL,
  `identifier` VARCHAR(255) NOT NULL,
  `launch` LONGTEXT NOT NULL,
  `scormtype` VARCHAR(5) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `sortorder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_scoes_data` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `value` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_objective` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `primaryobj` INT NOT NULL DEFAULT 0,
  `objectiveid` VARCHAR(255) NOT NULL,
  `satisfiedbymeasure` INT NOT NULL DEFAULT 1,
  `minnormalizedmeasure` DOUBLE NOT NULL DEFAULT 0.0000,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_objective_scoid_id` (`scoid`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_mapinfo` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `objectiveid` INT NOT NULL DEFAULT 0,
  `targetobjectiveid` INT NOT NULL DEFAULT 0,
  `readsatisfiedstatus` INT NOT NULL DEFAULT 1,
  `readnormalizedmeasure` INT NOT NULL DEFAULT 1,
  `writesatisfiedstatus` INT NOT NULL DEFAULT 0,
  `writenormalizedmeasure` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_mapinfo_scoid_id_objectiveid` (`scoid`,`id`,`objectiveid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_ruleconds` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `conditioncombination` VARCHAR(3) NOT NULL DEFAULT 'all',
  `ruletype` INT NOT NULL DEFAULT 0,
  `action` VARCHAR(25) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_ruleconds_scoid_id` (`scoid`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_rulecond` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `ruleconditionsid` INT NOT NULL DEFAULT 0,
  `refrencedobjective` VARCHAR(255) NOT NULL,
  `measurethreshold` DOUBLE NOT NULL DEFAULT 0.0000,
  `operator` VARCHAR(5) NOT NULL DEFAULT 'noOp',
  `cond` VARCHAR(30) NOT NULL DEFAULT 'always',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_rulecond_id_scoid_ruleconditionsid` (`id`,`scoid`,`ruleconditionsid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_rolluprule` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `childactivityset` VARCHAR(15) NOT NULL,
  `minimumcount` INT NOT NULL DEFAULT 0,
  `minimumpercent` DOUBLE NOT NULL DEFAULT 0.0000,
  `conditioncombination` VARCHAR(3) NOT NULL DEFAULT 'all',
  `action` VARCHAR(15) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_rolluprule_scoid_id` (`scoid`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_seq_rolluprulecond` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL DEFAULT 0,
  `rollupruleid` INT NOT NULL DEFAULT 0,
  `operator` VARCHAR(5) NOT NULL DEFAULT 'noOp',
  `cond` VARCHAR(25) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_scorm_seq_rolluprulecond_scoid_rollupruleid_id` (`scoid`,`rollupruleid`,`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_aicc_session` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `scormid` INT NOT NULL DEFAULT 0,
  `hacpsession` VARCHAR(255) NOT NULL,
  `scoid` INT NULL DEFAULT 0,
  `scormmode` VARCHAR(50) NULL,
  `scormstatus` VARCHAR(255) NULL,
  `attempt` INT NULL,
  `lessonstatus` VARCHAR(255) NULL,
  `sessiontime` VARCHAR(255) NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_attempt` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `userid` INT NOT NULL,
  `scormid` INT NOT NULL,
  `attempt` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_element` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `element` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `element` (`element`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_scorm_scoes_value` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `scoid` INT NOT NULL,
  `attemptid` INT NOT NULL,
  `elementid` INT NOT NULL,
  `value` LONGTEXT NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_subsection` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_url` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `externalurl` LONGTEXT NOT NULL,
  `display` INT NOT NULL DEFAULT 0,
  `displayoptions` LONGTEXT NULL,
  `parameters` LONGTEXT NULL,
  `timemodified` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(1333) NOT NULL DEFAULT 'Wiki',
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `firstpagetitle` VARCHAR(255) NOT NULL DEFAULT 'First Page',
  `wikimode` VARCHAR(20) NOT NULL DEFAULT 'collaborative',
  `defaultformat` VARCHAR(20) NOT NULL DEFAULT 'creole',
  `forceformat` INT NOT NULL DEFAULT 1,
  `editbegin` INT NOT NULL DEFAULT 0,
  `editend` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `course` (`course`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_subwikis` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `wikiid` INT NOT NULL DEFAULT 0,
  `groupid` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wiki_subwikis_wikiid_groupid_userid` (`wikiid`,`groupid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_pages` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `subwikiid` INT NOT NULL DEFAULT 0,
  `title` VARCHAR(255) NOT NULL DEFAULT 'title',
  `cachedcontent` LONGTEXT NOT NULL,
  `timecreated` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL DEFAULT 0,
  `timerendered` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  `pageviews` INT NOT NULL DEFAULT 0,
  `readonly` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wiki_pages_subwikiid_title_userid` (`subwikiid`,`title`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_versions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `pageid` INT NOT NULL DEFAULT 0,
  `content` LONGTEXT NOT NULL,
  `contentformat` VARCHAR(20) NOT NULL DEFAULT 'creole',
  `version` INT NOT NULL DEFAULT 0,
  `timecreated` INT NOT NULL DEFAULT 0,
  `userid` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_synonyms` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `subwikiid` INT NOT NULL DEFAULT 0,
  `pageid` INT NOT NULL DEFAULT 0,
  `pagesynonym` VARCHAR(255) NOT NULL DEFAULT 'Pagesynonym',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wiki_synonyms_pageid_pagesynonym` (`pageid`,`pagesynonym`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_links` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `subwikiid` INT NOT NULL DEFAULT 0,
  `frompageid` INT NOT NULL DEFAULT 0,
  `topageid` INT NOT NULL DEFAULT 0,
  `tomissingpage` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_wiki_locks` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `pageid` INT NOT NULL DEFAULT 0,
  `sectionname` VARCHAR(255) NULL,
  `userid` INT NOT NULL DEFAULT 0,
  `lockedat` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopallocation_scheduled` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `enabled` INT NOT NULL DEFAULT 0,
  `submissionend` INT NOT NULL,
  `timeallocated` INT NULL,
  `settings` LONGTEXT NULL,
  `resultstatus` INT NULL,
  `resultmessage` VARCHAR(1333) NULL,
  `resultlog` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshopallocation_scheduled_workshopid` (`workshopid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshop` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `course` INT NOT NULL,
  `name` VARCHAR(1333) NOT NULL,
  `intro` LONGTEXT NULL,
  `introformat` INT NOT NULL DEFAULT 0,
  `instructauthors` LONGTEXT NULL,
  `instructauthorsformat` INT NOT NULL DEFAULT 0,
  `instructreviewers` LONGTEXT NULL,
  `instructreviewersformat` INT NOT NULL DEFAULT 0,
  `timemodified` INT NOT NULL,
  `phase` INT NULL DEFAULT 0,
  `useexamples` INT NULL DEFAULT 0,
  `usepeerassessment` INT NULL DEFAULT 0,
  `useselfassessment` INT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NULL DEFAULT 80,
  `gradinggrade` DECIMAL(10,5) NULL DEFAULT 20,
  `strategy` VARCHAR(30) NOT NULL,
  `evaluation` VARCHAR(30) NOT NULL,
  `gradedecimals` INT NULL DEFAULT 0,
  `submissiontypetext` INT NOT NULL DEFAULT 1,
  `submissiontypefile` INT NOT NULL DEFAULT 1,
  `nattachments` INT NULL DEFAULT 1,
  `submissionfiletypes` VARCHAR(255) NULL,
  `latesubmissions` INT NULL DEFAULT 0,
  `maxbytes` INT NULL DEFAULT 100000,
  `examplesmode` INT NULL DEFAULT 0,
  `submissionstart` INT NULL DEFAULT 0,
  `submissionend` INT NULL DEFAULT 0,
  `assessmentstart` INT NULL DEFAULT 0,
  `assessmentend` INT NULL DEFAULT 0,
  `phaseswitchassessment` INT NOT NULL DEFAULT 0,
  `conclusion` LONGTEXT NULL,
  `conclusionformat` INT NOT NULL DEFAULT 1,
  `overallfeedbackmode` INT NULL DEFAULT 1,
  `overallfeedbackfiles` INT NULL DEFAULT 0,
  `overallfeedbackfiletypes` VARCHAR(255) NULL,
  `overallfeedbackmaxbytes` INT NULL DEFAULT 100000,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshop_submissions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `example` INT NULL DEFAULT 0,
  `authorid` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `timemodified` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NULL,
  `contentformat` INT NOT NULL DEFAULT 0,
  `contenttrust` INT NOT NULL DEFAULT 0,
  `attachment` INT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NULL,
  `gradeover` DECIMAL(10,5) NULL,
  `gradeoverby` INT NULL,
  `feedbackauthor` LONGTEXT NULL,
  `feedbackauthorformat` INT NULL DEFAULT 0,
  `timegraded` INT NULL,
  `published` INT NULL DEFAULT 0,
  `late` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshop_assessments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `submissionid` INT NOT NULL,
  `reviewerid` INT NOT NULL,
  `weight` INT NOT NULL DEFAULT 1,
  `timecreated` INT NULL DEFAULT 0,
  `timemodified` INT NULL DEFAULT 0,
  `grade` DECIMAL(10,5) NULL,
  `gradinggrade` DECIMAL(10,5) NULL,
  `gradinggradeover` DECIMAL(10,5) NULL,
  `gradinggradeoverby` INT NULL,
  `feedbackauthor` LONGTEXT NULL,
  `feedbackauthorformat` INT NULL DEFAULT 0,
  `feedbackauthorattachment` INT NULL DEFAULT 0,
  `feedbackreviewer` LONGTEXT NULL,
  `feedbackreviewerformat` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshop_grades` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `assessmentid` INT NOT NULL,
  `strategy` VARCHAR(30) NOT NULL,
  `dimensionid` INT NOT NULL,
  `grade` DECIMAL(10,5) NULL,
  `peercomment` LONGTEXT NULL,
  `peercommentformat` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshop_grades_assessmentid_strategy_dimensionid` (`assessmentid`,`strategy`,`dimensionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshop_aggregations` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `userid` INT NOT NULL,
  `gradinggrade` DECIMAL(10,5) NULL,
  `timegraded` INT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshop_aggregations_workshopid_userid` (`workshopid`,`userid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopeval_best_settings` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `comparison` INT NULL DEFAULT 5,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshopeval_best_settings_workshopid` (`workshopid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_accumulative` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `sort` INT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL DEFAULT 0,
  `grade` INT NOT NULL,
  `weight` INT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_comments` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `sort` INT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_numerrors` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `sort` INT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL DEFAULT 0,
  `descriptiontrust` INT NULL,
  `grade0` VARCHAR(50) NULL,
  `grade1` VARCHAR(50) NULL,
  `weight` INT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_numerrors_map` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `nonegative` INT NOT NULL,
  `grade` DECIMAL(10,5) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshopform_numerrors_map_workshopid_nonegative` (`workshopid`,`nonegative`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_rubric` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `sort` INT NULL DEFAULT 0,
  `description` LONGTEXT NULL,
  `descriptionformat` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_rubric_levels` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `dimensionid` INT NOT NULL,
  `grade` DECIMAL(10,5) NOT NULL,
  `definition` LONGTEXT NULL,
  `definitionformat` INT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_workshopform_rubric_config` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `workshopid` INT NOT NULL,
  `layout` VARCHAR(30) NULL DEFAULT 'list',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_workshopform_rubric_config_workshopid` (`workshopid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_paygw_paypal` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `paymentid` INT NOT NULL,
  `pp_orderid` VARCHAR(255) NOT NULL DEFAULT 'The ID of the order in PayPal',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_paygw_paypal_paymentid` (`paymentid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_calculated` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `answer` INT NOT NULL DEFAULT 0,
  `tolerance` VARCHAR(20) NOT NULL DEFAULT '0.0',
  `tolerancetype` INT NOT NULL DEFAULT 1,
  `correctanswerlength` INT NOT NULL DEFAULT 2,
  `correctanswerformat` INT NOT NULL DEFAULT 2,
  PRIMARY KEY (`id`),
  KEY `answer` (`answer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_calculated_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `synchronize` INT NOT NULL DEFAULT 0,
  `single` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 0,
  `correctfeedback` LONGTEXT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `answernumbering` VARCHAR(10) NOT NULL DEFAULT 'abc',
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_dataset_definitions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `category` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(255) NOT NULL,
  `type` INT NOT NULL DEFAULT 0,
  `options` VARCHAR(255) NOT NULL,
  `itemcount` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_dataset_items` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `definition` INT NOT NULL DEFAULT 0,
  `itemnumber` INT NOT NULL DEFAULT 0,
  `value` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `definition` (`definition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_datasets` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `datasetdefinition` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `question-datasetdefinition` (`question`,`datasetdefinition`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddimageortext` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  `dropzonevisibility` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddimageortext_drops` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `no` INT NOT NULL DEFAULT 0,
  `xleft` INT NOT NULL DEFAULT 0,
  `ytop` INT NOT NULL DEFAULT 0,
  `choice` INT NOT NULL DEFAULT 0,
  `label` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddimageortext_drags` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `no` INT NOT NULL DEFAULT 0,
  `draggroup` INT NOT NULL DEFAULT 0,
  `infinite` INT NOT NULL DEFAULT 0,
  `label` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddmarker` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  `showmisplaced` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddmarker_drops` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `no` INT NOT NULL DEFAULT 0,
  `shape` VARCHAR(255) NULL,
  `coords` LONGTEXT NOT NULL,
  `choice` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ddmarker_drags` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `no` INT NOT NULL DEFAULT 0,
  `label` LONGTEXT NOT NULL,
  `infinite` INT NOT NULL DEFAULT 0,
  `noofdrags` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_ddwtos` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_essay_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL,
  `responseformat` VARCHAR(16) NOT NULL DEFAULT 'editor',
  `responserequired` INT NOT NULL DEFAULT 1,
  `responsefieldlines` INT NOT NULL DEFAULT 15,
  `minwordlimit` INT NULL,
  `maxwordlimit` INT NULL,
  `attachments` INT NOT NULL DEFAULT 0,
  `attachmentsrequired` INT NOT NULL DEFAULT 0,
  `graderinfo` LONGTEXT NULL,
  `graderinfoformat` INT NOT NULL DEFAULT 0,
  `responsetemplate` LONGTEXT NULL,
  `responsetemplateformat` INT NOT NULL DEFAULT 0,
  `maxbytes` INT NOT NULL DEFAULT 0,
  `filetypeslist` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_essay_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_gapselect` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_match_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_match_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_match_subquestions` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `questiontext` LONGTEXT NOT NULL,
  `questiontextformat` INT NOT NULL DEFAULT 0,
  `answertext` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_multianswer` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `sequence` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_multichoice_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `layout` INT NOT NULL DEFAULT 0,
  `single` INT NOT NULL DEFAULT 0,
  `shuffleanswers` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `answernumbering` VARCHAR(10) NOT NULL DEFAULT 'abc',
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  `showstandardinstruction` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_multichoice_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_numerical` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `answer` INT NOT NULL DEFAULT 0,
  `tolerance` VARCHAR(255) NOT NULL DEFAULT '0.0',
  PRIMARY KEY (`id`),
  KEY `answer` (`answer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_numerical_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `showunits` INT NOT NULL DEFAULT 0,
  `unitsleft` INT NOT NULL DEFAULT 0,
  `unitgradingtype` INT NOT NULL DEFAULT 0,
  `unitpenalty` DECIMAL(12,7) NOT NULL DEFAULT 0.1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_numerical_units` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `multiplier` DECIMAL(38,19) NOT NULL DEFAULT 1.00000000000000000000,
  `unit` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `question-unit` (`question`,`unit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_ordering_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `layouttype` INT NOT NULL DEFAULT 0,
  `selecttype` INT NOT NULL DEFAULT 0,
  `selectcount` INT NOT NULL DEFAULT 2,
  `gradingtype` INT NOT NULL DEFAULT 0,
  `showgrading` INT NOT NULL DEFAULT 0,
  `numberingstyle` VARCHAR(10) NOT NULL DEFAULT 'none',
  `correctfeedback` LONGTEXT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_ordering_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_randomsamatch_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `choose` INT NOT NULL DEFAULT 4,
  `subcats` INT NOT NULL DEFAULT 1,
  `correctfeedback` LONGTEXT NOT NULL,
  `correctfeedbackformat` INT NOT NULL DEFAULT 0,
  `partiallycorrectfeedback` LONGTEXT NOT NULL,
  `partiallycorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `incorrectfeedback` LONGTEXT NOT NULL,
  `incorrectfeedbackformat` INT NOT NULL DEFAULT 0,
  `shownumcorrect` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_randomsamatch_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_qtype_shortanswer_options` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `questionid` INT NOT NULL DEFAULT 0,
  `usecase` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_qtype_shortanswer_options_questionid` (`questionid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_question_truefalse` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `question` INT NOT NULL DEFAULT 0,
  `trueanswer` INT NOT NULL DEFAULT 0,
  `falseanswer` INT NOT NULL DEFAULT 0,
  `showstandardinstruction` INT NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_repository_onedrive_access` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `timemodified` INT NOT NULL,
  `timecreated` INT NOT NULL,
  `usermodified` INT NOT NULL,
  `permissionid` VARCHAR(255) NOT NULL,
  `itemid` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mdl_search_simpledb_index` (
  `id` INT AUTO_INCREMENT NOT NULL,
  `docid` VARCHAR(255) NOT NULL,
  `itemid` INT NOT NULL,
  `title` LONGTEXT NULL,
  `content` LONGTEXT NULL,
  `contextid` INT NOT NULL,
  `areaid` VARCHAR(255) NOT NULL,
  `type` INT NOT NULL,
  `courseid` INT NOT NULL,
  `owneruserid` INT NULL,
  `modified` INT NOT NULL,
  `userid` INT NULL,
  `description1` LONGTEXT NULL,
  `description2` LONGTEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_search_simpledb_index_docid` (`docid`),
  KEY `owneruserid-contextid` (`owneruserid`,`contextid`),
  KEY `contextid` (`contextid`),
  KEY `courseid` (`courseid`),
  KEY `areaid` (`areaid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

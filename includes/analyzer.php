<?php

function getJobCategories()
{
    return [
        'it' => ['label' => 'IT / Software', 'keywords' => ['python', 'java', 'php', 'mysql', 'html', 'css', 'javascript', 'sql', 'react', 'nodejs', 'bootstrap', 'git', 'linux', 'mongodb', 'django', 'aws', 'machine learning', 'data analysis', 'typescript', 'docker', 'kubernetes', 'angular', 'vue', 'c++', 'rest api', 'jquery', 'laravel'], 'required' => ['html', 'css', 'javascript', 'sql', 'git'], 'icon' => 'fas fa-code', 'color' => '#0ea5e9'],
        'medical' => ['label' => 'Medical / Healthcare', 'keywords' => ['patient care', 'clinical', 'anatomy', 'physiology', 'pharmacology', 'nursing', 'diagnosis', 'treatment', 'medical records', 'first aid', 'cpr', 'laboratory', 'pathology', 'radiology', 'surgery', 'pediatrics', 'cardiology', 'icu', 'emergency', 'health informatics'], 'required' => ['patient care', 'first aid', 'clinical', 'diagnosis', 'pharmacology'], 'icon' => 'fas fa-heartbeat', 'color' => '#ef4444'],
        'teaching' => ['label' => 'Teaching / Education', 'keywords' => ['lesson planning', 'curriculum', 'classroom management', 'assessment', 'pedagogy', 'e-learning', 'mentoring', 'teaching', 'education', 'training', 'counseling', 'communication', 'ms office', 'research', 'academic writing', 'evaluation'], 'required' => ['lesson planning', 'classroom management', 'assessment', 'teaching', 'communication'], 'icon' => 'fas fa-chalkboard-teacher', 'color' => '#f59e0b'],
        'finance' => ['label' => 'Finance / Accounting', 'keywords' => ['accounting', 'tally', 'gst', 'taxation', 'auditing', 'financial analysis', 'ms excel', 'balance sheet', 'budgeting', 'forecasting', 'payroll', 'banking', 'investment', 'stock market', 'financial reporting', 'sap', 'cost accounting'], 'required' => ['accounting', 'tally', 'ms excel', 'gst', 'auditing'], 'icon' => 'fas fa-chart-line', 'color' => '#10b981'],
        'marketing' => ['label' => 'Marketing / HR', 'keywords' => ['digital marketing', 'seo', 'social media', 'content writing', 'branding', 'market research', 'advertising', 'crm', 'email marketing', 'google analytics', 'hr management', 'recruitment', 'payroll', 'training', 'communication', 'ms office', 'canva', 'photoshop'], 'required' => ['digital marketing', 'seo', 'social media', 'communication', 'ms office'], 'icon' => 'fas fa-bullhorn', 'color' => '#8b5cf6'],
        'engineering' => ['label' => 'Engineering', 'keywords' => ['autocad', 'solidworks', 'matlab', 'circuit design', 'mechanical design', 'civil engineering', 'structural analysis', 'project management', 'catia', 'ansys', 'embedded systems', 'plc', 'electrical', '3d modeling', 'quality control', 'manufacturing', 'construction'], 'required' => ['autocad', 'matlab', 'project management', 'quality control', 'mechanical design'], 'icon' => 'fas fa-cogs', 'color' => '#06b6d4'],
        'design' => ['label' => 'Design / Creative', 'keywords' => ['photoshop', 'illustrator', 'figma', 'adobe xd', 'ui/ux', 'graphic design', 'typography', 'branding', 'sketch', 'after effects', 'canva', 'wireframing', 'prototyping', 'motion graphics', 'web design', 'video editing', 'animation'], 'required' => ['photoshop', 'figma', 'ui/ux', 'graphic design', 'canva'], 'icon' => 'fas fa-paint-brush', 'color' => '#f97316'],
    ];
}

function getCategoryLabel($key)
{
    $cats = getJobCategories();
    return $cats[$key]['label'] ?? ucfirst($key);
}

function getCareerGoals($category, $score, $skills)
{
    $goals = [
        'it' => ['high' => ['Full Stack Developer', 'Software Engineer', 'Backend Developer', 'DevOps Engineer'], 'medium' => ['Junior Web Developer', 'PHP Developer', 'Frontend Developer', 'Database Administrator'], 'low' => ['Web Developer Intern', 'Junior Programmer', 'IT Support']],
        'medical' => ['high' => ['Clinical Specialist', 'Healthcare Manager', 'Senior Nurse', 'Medical Officer'], 'medium' => ['Staff Nurse', 'Lab Technician', 'Healthcare Assistant', 'Medical Coder'], 'low' => ['Healthcare Intern', 'Medical Receptionist', 'Pharmacy Assistant']],
        'teaching' => ['high' => ['Senior Teacher', 'Academic Coordinator', 'Curriculum Developer', 'School Principal'], 'medium' => ['Subject Teacher', 'Tutor', 'Educational Counselor', 'Training Coordinator'], 'low' => ['Teaching Assistant', 'Tutor Intern', 'Education Support Staff']],
        'finance' => ['high' => ['Chartered Accountant', 'Financial Analyst', 'CFO', 'Tax Consultant'], 'medium' => ['Accountant', 'Audit Assistant', 'Finance Executive', 'Tax Analyst'], 'low' => ['Accounts Assistant', 'Bookkeeper', 'Finance Intern']],
        'marketing' => ['high' => ['Marketing Manager', 'HR Director', 'Brand Strategist', 'Digital Marketing Head'], 'medium' => ['HR Executive', 'Social Media Manager', 'Content Strategist', 'Recruiter'], 'low' => ['Marketing Intern', 'HR Assistant', 'Content Writer Intern']],
        'engineering' => ['high' => ['Senior Engineer', 'Project Manager', 'Design Engineer', 'Chief Engineer'], 'medium' => ['Junior Engineer', 'Site Engineer', 'Quality Engineer', 'CAD Designer'], 'low' => ['Engineering Intern', 'Technical Assistant', 'Site Supervisor']],
        'design' => ['high' => ['Creative Director', 'UI/UX Lead', 'Art Director', 'Brand Designer'], 'medium' => ['Graphic Designer', 'UI Designer', 'Motion Designer', 'Web Designer'], 'low' => ['Design Intern', 'Junior Designer', 'Freelance Designer']],
    ];
    $cat = $goals[$category] ?? $goals['it'];
    $level = $score >= 70 ? 'high' : ($score >= 40 ? 'medium' : 'low');
    return $cat[$level];
}

function getMissingSkills($category, $userSkills)
{
    $cats = getJobCategories();
    $required = $cats[$category]['required'] ?? $cats['it']['required'];
    $allKw = $cats[$category]['keywords'] ?? $cats['it']['keywords'];
    $userLower = array_map('strtolower', array_map('trim', $userSkills));
    $missing = [];
    foreach ($required as $rk) {
        if (!in_array(strtolower($rk), $userLower)) $missing[] = $rk;
    }
    $extra = [];
    foreach ($allKw as $kw) {
        if (!in_array(strtolower($kw), $userLower) && !in_array($kw, $missing)) {
            $extra[] = $kw;
            if (count($extra) >= 5) break;
        }
    }
    return ['required' => $missing, 'recommended' => $extra];
}

function getSkillSuggestions($missingSkills, $category)
{
    $platforms = ['Coursera', 'Udemy', 'YouTube', 'LinkedIn Learning', 'NPTEL', 'edX'];
    $suggestions = [];
    foreach ($missingSkills['required'] as $s) {
        $suggestions[] = ['skill' => $s, 'priority' => 'High', 'platform' => $platforms[array_rand($platforms)], 'reason' => 'Required for ' . getCategoryLabel($category) . ' jobs'];
    }
    foreach ($missingSkills['recommended'] as $s) {
        $suggestions[] = ['skill' => $s, 'priority' => 'Medium', 'platform' => $platforms[array_rand($platforms)], 'reason' => 'Boosts ATS score for ' . getCategoryLabel($category)];
    }
    return $suggestions;
}

function detectCategoryMismatch($userSkills, $selectedCategory, $cats)
{
    // Count how many skills match each category
    $categoryMatches = [];
    foreach ($cats as $catKey => $catData) {
        $count = 0;
        foreach ($userSkills as $sk) {
            $sl = strtolower(trim($sk));
            foreach ($catData['keywords'] as $kw) {
                if (stripos($sl, $kw) !== false || stripos($kw, $sl) !== false) {
                    $count++;
                    break;
                }
            }
        }
        $categoryMatches[$catKey] = $count;
    }

    // Find best matching category
    arsort($categoryMatches);
    $bestCategory = array_key_first($categoryMatches);
    $bestCount = $categoryMatches[$bestCategory];
    $selectedCount = $categoryMatches[$selectedCategory] ?? 0;

    // If selected category has 0 or very few matches compared to best match
    // and best match is a different category — it is a mismatch
    if ($bestCount > 0 && $bestCategory !== $selectedCategory && $selectedCount < 2) {
        return [
            'mismatch' => true,
            'detected' => $bestCategory,
            'selectedCount' => $selectedCount,
            'bestCount' => $bestCount
        ];
    }
    return ['mismatch' => false];
}

function analyzeResume($data, $resume_id, $user_id, $conn)
{
    $score = 0;
    $mistakes = [];
    $category = $data['job_category'] ?? 'it';
    $cats = getJobCategories();
    $catData = $cats[$category] ?? $cats['it'];
    $ats = $catData['keywords'];

    // Personal Info — 10 pts
    if (
        !empty($data['name']) && strlen(trim($data['name'])) > 1 &&
        !empty($data['email']) && !empty($data['phone'])
    ) $score += 10;
    else $mistakes[] = ['section' => 'Personal Info', 'mistake' => 'Incomplete personal information. Add full name, email and phone number.', 'severity' => 'high'];

    // Education — 15 pts
    if (!empty($data['education']) && strlen(trim($data['education'])) > 5) $score += 15;
    else $mistakes[] = ['section' => 'Education', 'mistake' => 'Education details missing. Add your degree, college and year.', 'severity' => 'high'];

    // Skills — up to 25 pts
    $skillStr = $data['skills'] ?? '';
    $skills = array_filter(array_map('trim', explode(',', $skillStr)));
    $sp = 0;

    // ── CATEGORY MISMATCH DETECTION ──
    $mismatchResult = detectCategoryMismatch($skills, $category, $cats);
    $mismatch = false;
    $detectedCategory = '';
    if ($mismatchResult['mismatch']) {
        $mismatch = true;
        $detectedCategory = $mismatchResult['detected'];
        $detectedLabel = getCategoryLabel($detectedCategory);
        $selectedLabel = getCategoryLabel($category);
        // Big penalty — max score becomes 35 for wrong category resume
        $mistakes[] = [
            'section' => 'Job Category Mismatch',
            'mistake' => "MISMATCH DETECTED: Your resume appears to be for {$detectedLabel} but you selected {$selectedLabel}. Your skills do not match the {$selectedLabel} job category. Please upload a {$selectedLabel} resume or select {$detectedLabel} category.",
            'severity' => 'high'
        ];
    }

    foreach ($skills as $sk) {
        $sl = strtolower(trim($sk));
        $isAts = 0;
        foreach ($ats as $kw) {
            if (stripos($sl, $kw) !== false || stripos($kw, $sl) !== false) {
                $isAts = 1;
                break;
            }
        }
        $pts = $isAts ? 3 : 1;
        $sp += $pts;
        $ss = min($pts * 10, 30);
        $sn = mysqli_real_escape_string($conn, trim($sk));
        mysqli_query($conn, "INSERT INTO skills(resume_id,user_id,skill_name,skill_score,is_ats)VALUES('$resume_id','$user_id','$sn','$ss','$isAts')");
    }
    if (count($skills) >= 5) {
        $score += min(25, $sp);
    } else {
        $mistakes[] = ['section' => 'Skills', 'mistake' => 'Add at least 5 relevant skills for a better ATS score.', 'severity' => 'medium'];
        $score += min(8, $sp);
    }

    // Experience — 20 pts
    if (!empty($data['experience']) && strlen(trim($data['experience'])) > 5) $score += 20;
    else $mistakes[] = ['section' => 'Experience', 'mistake' => 'No work experience or internship mentioned. Add any relevant experience.', 'severity' => 'medium'];

    // Projects — 15 pts
    if (!empty($data['projects']) && strlen(trim($data['projects'])) > 5) $score += 15;
    else $mistakes[] = ['section' => 'Projects', 'mistake' => 'No projects listed. Add 2-3 projects with technologies used.', 'severity' => 'medium'];

    // Certifications — 10 pts
    if (!empty($data['certifications']) && strlen(trim($data['certifications'])) > 3) $score += 10;
    else $mistakes[] = ['section' => 'Certifications', 'mistake' => 'No certifications added. Add Coursera, NPTEL or Google certifications.', 'severity' => 'low'];

    // Extracurriculars — 5 pts
    if (!empty($data['extracurriculars']) && strlen(trim($data['extracurriculars'])) > 3) $score += 5;
    else $mistakes[] = ['section' => 'Extracurriculars', 'mistake' => 'No extracurricular activities listed. Add NSS, sports or clubs.', 'severity' => 'low'];

    // ── APPLY MISMATCH PENALTY ──
    // If category mismatch detected — cap score at 35 (Weak/Poor)
    if ($mismatch) {
        $score = min($score, 35);
    }

    $score = min(100, $score);

    // Save mistakes
    foreach ($mistakes as $m) {
        $sec = mysqli_real_escape_string($conn, $m['section']);
        $mis = mysqli_real_escape_string($conn, $m['mistake']);
        $sev = mysqli_real_escape_string($conn, $m['severity']);
        mysqli_query($conn, "INSERT INTO mistake_roster(resume_id,user_id,section,mistake,description,severity)VALUES('$resume_id','$user_id','$sec','$mis','$mis','$sev')");
    }

    $userSkills = array_map('trim', explode(',', $skillStr));
    $missing = getMissingSkills($category, $userSkills);
    $suggestions = getSkillSuggestions($missing, $category);
    $careerGoals = getCareerGoals($category, $score, $userSkills);

    return ['score' => $score, 'mistakes' => $mistakes, 'missing' => $missing, 'suggestions' => $suggestions, 'career_goals' => $careerGoals, 'mismatch' => $mismatch, 'detected_category' => $detectedCategory];
}

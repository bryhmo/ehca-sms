<?php

namespace App\Enums;

enum AssessmentType: string
{
    case Assignment = 'Assignment';
    case ClassTest = 'Class Test';
    case Project = 'Project';
    case MidTerm = 'Mid-Term';
    case Examination = 'Examination';
}

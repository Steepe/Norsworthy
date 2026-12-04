<?php

namespace App\Models;

use CodeIgniter\Model;

class InquiryModel extends Model
{
    protected $table = 'inquiries';
    protected $allowedFields = ['name', 'email', 'phone', 'company', 'subject', 'routed_to', 'message', 'status', 'ip_address', 'consent_at'];
    protected $useTimestamps = true;
}

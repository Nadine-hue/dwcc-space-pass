<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequesterDecisionDocumentVersion extends Model
{
    public $timestamps = false;
    protected $fillable = ['requester_decision_id','document_version_id','document_kind'];
}

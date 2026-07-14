<?php

namespace App\Traits;

use App\Models\AuditLog;

trait Auditable
{
    /**
     * Boot the auditable trait for a model.
     */
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->auditEvent('created');
        });

        static::updated(function ($model) {
            $model->auditEvent('updated');
        });

        static::deleted(function ($model) {
            $model->auditEvent('deleted');
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->auditEvent('restored');
            });
        }
    }

    /**
     * Log the audit event.
     */
    protected function auditEvent($event)
    {
        $old = [];
        $new = [];

        if ($event === 'updated') {
            $old = $this->getOriginal();
            $new = $this->getAttributes();

            // Clean and filter arrays for comparison
            $old = $this->cleanAttributesForAudit($old);
            $new = $this->cleanAttributesForAudit($new);

            // Get only changed attributes
            $changedOld = [];
            $changedNew = [];

            foreach ($new as $key => $value) {
                $oldValue = $old[$key] ?? null;
                if ($oldValue !== $value) {
                    $changedOld[$key] = $oldValue;
                    $changedNew[$key] = $value;
                }
            }

            $old = $changedOld;
            $new = $changedNew;

        } elseif ($event === 'created') {
            $new = $this->cleanAttributesForAudit($this->getAttributes());
        } elseif ($event === 'deleted') {
            $old = $this->cleanAttributesForAudit($this->getAttributes());
        } elseif ($event === 'restored') {
            $new = $this->cleanAttributesForAudit($this->getAttributes());
        }

        AuditLog::create([
            'auditable_type' => get_class($this),
            'auditable_id' => $this->id,
            'event' => $event,
            'user_id' => auth()->id(),
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Clean attributes for audit logging.
     */
    protected function cleanAttributesForAudit($attributes)
    {
        $cleaned = [];
        
        foreach ($attributes as $key => $value) {
            // Skip sensitive fields
            if (in_array($key, ['password', 'remember_token'])) {
                continue;
            }

            // Handle arrays and objects
            if (is_array($value)) {
                $cleaned[$key] = json_encode($value);
            } elseif (is_object($value)) {
                $cleaned[$key] = json_encode($value);
            } elseif (is_null($value)) {
                $cleaned[$key] = null;
            } else {
                $cleaned[$key] = (string) $value;
            }
        }

        return $cleaned;
    }

    /**
     * Get all audits for this model.
     */
    public function audits()
    {
        return $this->morphMany(AuditLog::class, 'auditable');
    }
}

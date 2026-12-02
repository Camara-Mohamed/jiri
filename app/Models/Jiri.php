<?php

namespace App\Models;

use App\Enums\ContactRole;
use App\Enums\JiriStatus;
use Database\Factories\JiriFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

#[Fillable(['user_id', 'title', 'description', 'date', 'start_time', 'end_time', 'status', 'local'])]
class Jiri extends Model
{
    /** @use HasFactory<JiriFactory> */
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => JiriStatus::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Contact, $this>
     */
    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'contact_jiri')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Contact, $this>
     */
    public function evaluators(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', ContactRole::Evaluator);
    }

    /**
     * @return BelongsToMany<Contact, $this>
     */
    public function evaluated(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', ContactRole::Evaluated);
    }

    /**
     * @return BelongsToMany<Project, $this>
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'jiri_project')
            ->withTimestamps();
    }

    public function formattedDate(): string
    {
        return Carbon::parse($this->date)->format('d/m/Y');
    }

    public function formattedDateText(): string
    {
        $date = Carbon::parse($this->date);
        $date->locale(app()->getLocale());

        return $date->translatedFormat('d F Y');
    }

    public function formattedTimeStartAndEnd(): string
    {
        return Carbon::parse($this->start_time)->format('H:i').' - '.Carbon::parse($this->end_time)->format('H:i');
    }
}

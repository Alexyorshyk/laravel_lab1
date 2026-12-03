// Додайте імпорти Relations та ці методи до стандартної App\Models\User:
public function projects(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Project::class); }
public function authoredTasks(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Task::class, 'author_id'); }
public function assignedTasks(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Task::class, 'assigned_to'); }
public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(Comment::class); }
public function files(): \Illuminate\Database\Eloquent\Relations\MorphMany { return $this->morphMany(File::class, 'fileable'); }
<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Determine whether the user can view the model.
     * Public documents dapat dilihat oleh semua orang.
     * Draft/unpublished hanya bisa dilihat oleh owner atau admin.
     */
    public function view(User $user, Document $document): bool
    {
        if ($document->status === 'published') {
            return true;
        }

        return $user->id === $document->user_id || $user->hasRole('admin');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('lecturer');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Document $document): bool
    {
        // Owner bisa update own documents
        // Admin bisa update semua
        return $user->id === $document->user_id || $user->hasRole('admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->hasRole('admin');
    }

    /**
     * Determine whether the user can download the model.
     */
    public function download(User $user, Document $document): bool
    {
        if (!$document->isPublished()) {
            return $user->id === $document->user_id || $user->hasRole('admin');
        }

        return true;
    }

    /**
     * Determine whether the user can publish/unpublish the model.
     */
    public function publish(User $user, Document $document): bool
    {
        return $user->hasRole('admin');
    }
}

<?php

namespace App\Livewire\Diver;

use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class BooksLibrary extends Component
{
    public string $search = '';
    public ?int $readingBookId = null;

    public function openBook(int $bookId): void
    {
        $book = Book::findOrFail($bookId);
        $this->authorize('view', $book);
        $this->readingBookId = $bookId;
    }

    public function closeReader(): void
    {
        $this->readingBookId = null;
    }

    public function render()
    {
        $user = Auth::user();
        $userRoles = $user ? $user->roles->pluck('name')->toArray() : [];

        $books = Book::query()
            ->where('is_published', true)
            ->when(! in_array('admin', $userRoles), function ($query) use ($userRoles) {
                $query->whereHas('roles', function ($q) use ($userRoles) {
                    $q->whereIn('role_name', $userRoles);
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title_ar', 'like', '%' . $this->search . '%')
                        ->orWhere('title_en', 'like', '%' . $this->search . '%');
                });
            })
            ->latest()
            ->get();

        $readingBook = $this->readingBookId ? Book::find($this->readingBookId) : null;

        return view('livewire.diver.books-library', [
            'books' => $books,
            'readingBook' => $readingBook,
        ])->layout('components.layouts.app');
    }
}

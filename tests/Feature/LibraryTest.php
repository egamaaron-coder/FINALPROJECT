<?php

namespace Tests\Feature;

use App\Filament\Resources\Books\Pages\CreateBook;
use App\Filament\Resources\Books\Pages\ListBooks;
use App\Filament\Resources\Borrowings\Pages\CreateBorrowing;
use App\Filament\Resources\Borrowings\Pages\EditBorrowing;
use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_requires_login(): void
    {
        $this->get('/')->assertRedirect('/admin');
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_password_is_hashed_and_optional_on_edit(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test(CreateUser::class)->fillForm([
            'name' => 'Library Staff', 'email' => 'staff@example.com', 'password' => 'sample-password',
        ])->call('create')->assertHasNoFormErrors();

        $user = User::whereEmail('staff@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('sample-password', $user->password));
        Livewire::test(EditUser::class, ['record' => $user->id])
            ->assertFormSet(['password' => null])
            ->fillForm(['name' => 'Updated'])->call('save')->assertHasNoFormErrors();
        $this->assertSame($user->password, $user->fresh()->password);
        $this->get('/admin/users')->assertOk()->assertDontSee($user->password);
    }

    public function test_bulk_delete_keeps_the_signed_in_account(): void
    {
        $staff = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($staff);

        $this->get('/admin/users/'.$staff->id)
            ->assertOk()->assertSee($staff->email)->assertDontSee($staff->password);

        Livewire::test(ListUsers::class)
            ->assertTableActionHidden('delete', $staff)
            ->callTableBulkAction('delete', [$staff, $other]);

        $this->assertModelExists($staff);
        $this->assertModelMissing($other);
    }

    public function test_lending_and_return_flow(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test(CreateCategory::class)->fillForm(['name' => 'Fiction'])
            ->call('create')->assertHasNoFormErrors();

        Livewire::test(CreateBook::class)->fillForm([
            'title' => 'The Lost Map', 'author' => 'A. Santos', 'isbn' => '9781234567897',
            'category_id' => Category::firstOrFail()->id, 'publication_date' => '2020-04-01',
            'quantity' => 1,
        ])->call('create')->assertHasNoFormErrors();

        $book = Book::firstOrFail();
        $this->assertTrue($book->category->books->contains($book));
        $loan = [
            'book_id' => $book->id, 'borrower_name' => 'Ana', 'borrow_date' => '2020-05-01',
            'due_date' => '2020-05-15',
        ];
        Livewire::test(CreateBorrowing::class)->fillForm(['due_date' => '2020-04-30'] + $loan)
            ->call('create')->assertHasFormErrors(['due_date']);
        Livewire::test(CreateBorrowing::class)->fillForm($loan)->call('create')->assertHasNoFormErrors();
        $first = Borrowing::firstOrFail();
        $this->get('/admin/categories/'.$book->category_id)->assertOk()->assertSee('Fiction');
        $this->get('/admin/books/'.$book->id)->assertOk()->assertSee('Fiction');
        $this->get('/admin/borrowings/'.$first->id)->assertOk()->assertSee('The Lost Map');

        Livewire::test(ListBooks::class)
            ->assertTableActionHidden('delete', $book)
            ->callTableBulkAction('delete', [$book]);
        Livewire::test(ListCategories::class)
            ->assertTableActionHidden('delete', $book->category)
            ->callTableBulkAction('delete', [$book->category]);
        $this->assertModelExists($book);
        $this->assertModelExists($book->category);
        $this->assertSame('Borrowed', $first->status);
        $this->assertTrue($first->book->borrowings->contains($first));
        Livewire::test(CreateBorrowing::class)->fillForm($loan)->call('create')->assertHasFormErrors(['book_id']);
        Livewire::test(EditBorrowing::class, ['record' => $first->id])
            ->fillForm(['return_date' => '2020-05-06'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('Returned', $first->fresh()->status);
        Livewire::test(CreateBorrowing::class)->fillForm($loan)->call('create')->assertHasNoFormErrors();
        $this->get('/admin')->assertOk();
        $this->get('/admin/categories')->assertOk()->assertSee('Fiction');
        $this->get('/admin/books')->assertOk()->assertSee('Fiction');
        $this->get('/admin/borrowings')->assertOk()->assertSee('The Lost Map');
        $this->get('/admin/books/'.$book->id.'/edit')->assertOk();
        $this->get('/admin/categories/'.$book->category_id.'/edit')->assertOk();
    }
}

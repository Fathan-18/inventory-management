<?php

namespace App\Services;

use App\Models\Member;
use App\Repositories\Contracts\MemberRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MemberService
{
    public function __construct(
        private readonly MemberRepositoryInterface $memberRepository,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->memberRepository->paginate($filters, $perPage);
    }

    public function findOrFail(int $id): Member
    {
        $member = $this->memberRepository->find($id);

        if (! $member) {
            throw new ModelNotFoundException('Member not found.');
        }

        return $member;
    }

    public function create(array $data, ?UploadedFile $photo = null): Member
    {
        if ($photo) {
            $data['photo'] = $this->storePhoto($photo);
        }

        return $this->memberRepository->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $photo = null): Member
    {
        $member = $this->findOrFail($id);

        if ($photo) {
            $this->deletePhoto($member->photo);
            $data['photo'] = $this->storePhoto($photo);
        }

        return $this->memberRepository->update($member, $data);
    }

    public function delete(int $id): void
    {
        $member = $this->findOrFail($id);
        $this->deletePhoto($member->photo);
        $this->memberRepository->delete($member);
    }

    private function storePhoto(UploadedFile $photo): string
    {
        return $photo->store('members', 'public');
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

@props(['colspan' => 6, 'message' => 'Tidak ada data ditemukan.', 'icon' => 'package'])

<tr>
    <td colspan="{{ $colspan }}" class="px-4 py-12 text-center">
        <div class="mx-auto w-10 h-10 rounded-full bg-[#F4F5F7] border border-[#E5E7EB] text-[#9CA3AF] flex items-center justify-center mb-2.5">
            <x-icon :name="$icon" class="w-4 h-4" />
        </div>
        <p class="text-[13px] text-[#6B7280]">{{ $message }}</p>
    </td>
</tr>

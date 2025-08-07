<div>
  @auth
    <button wire:click="doLike" class="cursor-pointer">
      <span
        class="text-[36px] {{ (
          $isLiked ?
          'text-red-600' :
          'text-gray-600'
        ) }}"
      >
        &hearts;
      </span>
    </button>
  @endauth
</div>

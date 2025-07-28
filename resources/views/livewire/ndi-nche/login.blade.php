<div>
    <div class="h-screen flex items-center justify-center bg-gradient-to-r from-black via-red-500 to-green-500">
   <div class="w-full max-w-xs">
  <form action="" wire:submit="loginStaff" class="  rounded px-8 pt-6 pb-8 mb-4" >
    <div class="mb-4">

      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight
      focus:outline-none focus:shadow-outline" id="username" type="text" placeholder="User ID" wire:model="userid">
      @error('userid') <span class="bg-black p-1 m-2 text text-red-500">{{ $message }}</span> @enderror
    </div>
    <div class="mb-6">

      <input class="shadow appearance-none border border-red-500 rounded w-full py-2 px-3 text-gray-700 mb-3
      leading-tight focus:outline-none focus:shadow-outline" id="password" type="password" placeholder="Password" wire:model="password">
@error('password') <span class="bg-black p-1 m-2 text text-red-500">{{ $message }}</span> @enderror
    </div>
    <div class="flex items-center justify-between">
      <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none
      focus:shadow-outline" type="submit">
        Sign In
      </button>
      <a class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800 bg-slate-50
      w-fit p-1 rounded" href="#">
        Forgot Password?
      </a>
    </div>
  </form>
</div>

<button wire:click="testRedirect">Go to Dashboard</button>

</div>
</div>

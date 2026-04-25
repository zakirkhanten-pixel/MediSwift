<div class="flex gap-4 mb-8 border-b border-gray-100 pb-4 overflow-x-auto">
    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('admin.categories.*') ? 'bg-[#0066CC] text-white' : 'text-gray-500 hover:bg-gray-100' }}">Categories</a>
    <a href="{{ route('admin.manufacturers.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('admin.manufacturers.*') ? 'bg-[#0066CC] text-white' : 'text-gray-500 hover:bg-gray-100' }}">Manufacturers</a>
    <a href="{{ route('admin.medicines.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('admin.medicines.*') ? 'bg-[#0066CC] text-white' : 'text-gray-500 hover:bg-gray-100' }}">Medicines</a>
    <a href="{{ route('admin.pharmacies.index') }}" class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('admin.pharmacies.*') ? 'bg-[#0066CC] text-white' : 'text-gray-500 hover:bg-gray-100' }}">Pharmacies</a>
</div>

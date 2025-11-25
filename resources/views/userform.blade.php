<x-layout>
    h1>User Form</h1>
<form action="/adduser" method="post">
    @csrf
    <div>
        <label for="name">Name</label><br>
        <input type="text" id="name" value="{{ old('name') }}" name="name" class="{{$errors->first('name')?'border border-red-800': ''}}">
        <div style="color: red;">@error('name'){{ $message }} @enderror</div>
    </div>
    <div>
        <label for="email">Email</label><br>
        <input type="text" id="email" value="{{ old('email') }}" name="email" class="{{$errors->first('email')?'border border-red-800': ''}}">
        <div style="color: red;">@error('email'){{ $message }} @enderror</div>

    </div>
    <div>
        <h3>Skills</h3>
        <input type="checkbox" name="skill[]" id="PHP" value="PHP" {{ (is_array(old('skill')) && in_array('PHP', old('skill'))) ? 'checked' : '' }}>
        <label for="PHP">PHP</label>
        <input type="checkbox" name="skill[]" id="Node" value="Node" {{ (is_array(old('skill')) && in_array('Node', old('skill'))) ? 'checked' : '' }}>
        <label for="Node">Node</label>
        <input type="checkbox" name="skill[]" id="Java" value="Java" {{ (is_array(old('skill')) && in_array('Java', old('skill'))) ? 'checked' : '' }}>
        <label for="Java">Java</label>
        <div style="color: red;">@error('skill'){{ $message }} @enderror</div>
    </div>
    <div>
        <h3>Gender</h3>
        <input type="radio" name="gender" id="male" value="male" {{ old('gender') == 'male' ? 'checked' : '' }}>
        <label for="male">Male</label>
        <input type="radio" name="gender" id="female" value="female" {{ old('gender') == 'female' ? 'checked' : '' }}>
        <label for="female">Female</label>
        <div style="color: red;">@error('gender'){{ $message }} @enderror</div>
    </div>
    <div>
        <label for="city">City</label><br>
        <input type="text" id="city" value="{{ old('city') }}" name="city" class="{{$errors->first('city')?'border border-red-800': ''}}">
        <div style="color: red;">@error('city'){{ $message }} @enderror</div>

    </div>
    <input type="submit" value="Add Details">
</form>
</x-layout>
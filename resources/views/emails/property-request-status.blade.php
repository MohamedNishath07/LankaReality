<!DOCTYPE html>
<html>
<body>
    <p>Hello,</p>
    @if ($status === 'approved')
        <p>Great news! Your property request "{{ $title }}" has been approved and published.</p>
        @if ($propertyUrl)
            <p>View it here: <a href="{{ $propertyUrl }}">{{ $propertyUrl }}</a></p>
        @endif
    @else
        <p>Your property request "{{ $title }}" was not approved at this time.</p>
    @endif
    <p>Thank you.</p>
</body>
</html>

<div>
    @props(['field', 'bag' => 'default'])
                      @error($field, $bag)
                          <span class="text-danger">{{ $message }}</span>
                      @enderror
                    
                    </div>